<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display list of orders
     */
    public function index(Request $request)
    {
        $query = Order::with('user', 'items');

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Payment status filter
        if (in_array($request->payment_status, ['paid', 'unpaid'], true)) {
            $query->where('payment_status', $request->payment_status);
        }

        // Customer/User filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => [
                'status' => $request->status ?? 'all',
                'payment_status' => $request->payment_status ?? 'all',
                'user_id' => $request->user_id ?? '',
                'from_date' => $request->from_date ?? '',
                'to_date' => $request->to_date ?? '',
            ]
        ]);
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', ['order' => $order]);
    }

    /**
     * Download order invoice as PDF
     */
    public function invoice(Order $order)
    {
        $order->load('items.product', 'user');

        // Admin always gets the complete proforma invoice with the full GST
        // breakdown and GST-inclusive total, regardless of order status.
        $pdf = Pdf::loadView('orders.invoice', ['order' => $order, 'complete' => true]);

        return $pdf->download('Proforma-Invoice-' . $order->order_number . '.pdf');
    }

    /**
     * Show edit form
     */
    public function edit(Order $order)
    {
        $order->load('items.product');
        return view('admin.orders.edit', ['order' => $order]);
    }

    /**
     * Fetch customers via AJAX search
     */
    public function fetchCustomers(Request $request)
    {
        $search = $request->input('search', '');

        $users = User::where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }

    /**
     * Update order with documents and status
     */
    public function update(Request $request, Order $order, OrderService $orderService)
    {
        $request->validate([
            'status' => 'nullable|in:pending,confirmed,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:paid,unpaid',
            'quantity' => 'nullable|array',
            'quantity.*' => 'integer|min:1|max:10000',
            'unit_price' => 'nullable|array',
            'unit_price.*' => 'numeric|min:0',
            'delivered_quantity' => 'nullable|array',
            'delivered_quantity.*' => 'nullable|integer|min:0|max:10000',
            'item_id' => 'nullable|array',
        ]);

        $originalStatus = $order->status;
        $originalPaymentStatus = $order->payment_status;

        $data = [];

        // Handle PI uploads and links (filesystem writes, kept outside the DB transaction)
        if ($request->hasFile('pi_file')) {
            $file = $request->file('pi_file');
            $filename = 'pi_' . $order->id . '_' . time() . '.pdf';
            $file->move(public_path('documents/pi'), $filename);
            $data['pi_file'] = 'documents/pi/' . $filename;
        } elseif ($request->filled('pi_link')) {
            $data['pi_link'] = $request->input('pi_link');
        }

        // Handle Invoice uploads and links
        if ($request->hasFile('invoice_file')) {
            $file = $request->file('invoice_file');
            $filename = 'invoice_' . $order->id . '_' . time() . '.pdf';
            $file->move(public_path('documents/invoice'), $filename);
            $data['invoice_file'] = 'documents/invoice/' . $filename;
        } elseif ($request->filled('invoice_link')) {
            $data['invoice_link'] = $request->input('invoice_link');
        }

        // Handle Docket uploads and links
        if ($request->hasFile('docket_file')) {
            $file = $request->file('docket_file');
            $filename = 'docket_' . $order->id . '_' . time() . '.pdf';
            $file->move(public_path('documents/docket'), $filename);
            $data['docket_file'] = 'documents/docket/' . $filename;
        } elseif ($request->filled('docket_link')) {
            $data['docket_link'] = $request->input('docket_link');
        }

        $quantitiesUpdated = false;
        $backorderItems = [];
        $backorder = null;

        DB::transaction(function () use (
            $request, $order, $orderService,
            &$data, &$quantitiesUpdated, &$backorderItems, &$backorder
        ) {
            // Handle quantity / price / delivered updates for order items
            if ($request->filled('item_id') && $request->filled('quantity')) {
                $itemIds = $request->input('item_id');
                $quantities = $request->input('quantity');
                $prices = $request->input('unit_price', []);
                $delivered = $request->input('delivered_quantity', []);

                $newSubtotal = 0;
                foreach ($itemIds as $index => $itemId) {
                    $item = OrderItem::find($itemId);
                    if (!$item || $item->order_id !== $order->id) {
                        continue;
                    }

                    $perBox = $item->product?->qty_per_box ?? 1;
                    $alreadyMoved = $item->pendingQty();
                    $newQuantity = (int) $quantities[$index];

                    // Update unit price (per piece) if the admin edited it
                    if (isset($prices[$index]) && $prices[$index] !== '') {
                        $item->unit_price = $prices[$index];
                    }

                    // Delivered qty: empty or >= ordered = delivered in full (NULL).
                    $deliveredQty = $delivered[$index] ?? null;
                    $item->delivered_quantity = ($deliveredQty === null || $deliveredQty === '' || (int) $deliveredQty >= $newQuantity)
                        ? null
                        : (int) $deliveredQty;

                    // Ordered quantity stays as the record of what was ordered and paid.
                    // The amount is billed on the delivered quantity; any shortfall not
                    // already moved goes to a new (already paid) order.
                    $item->quantity = $newQuantity;
                    $difference = $item->pendingQty() - $alreadyMoved;
                    // ponytail: raising delivered back up does not shrink earlier backorders; admin edits/cancels them by hand.
                    if ($difference > 0) {
                        $backorderItems[] = [
                            'product_id'   => $item->product_id,
                            'product_name' => $item->product_name,
                            'unit_price'   => $item->unit_price,
                            'quantity'     => $difference,
                            'subtotal'     => $item->unit_price * $perBox * $difference,
                        ];
                    }

                    $item->subtotal = $item->unit_price * $perBox * $item->deliveredQty();
                    $item->save();
                    $newSubtotal += $item->subtotal;
                    $quantitiesUpdated = true;
                }

                // Update order subtotal and total_amount
                if ($quantitiesUpdated) {
                    $data['subtotal'] = $newSubtotal;
                    $data['total_amount'] = $newSubtotal;
                }
            }

            // Handle status update
            if ($request->filled('status')) {
                $data['status'] = $request->input('status');
            }

            if ($request->filled('payment_status')) {
                $data['payment_status'] = $request->input('payment_status');
            }

            // Update order with new data
            if (!empty($data)) {
                $order->update($data);
            }

            // Short-supplied quantities go into a follow-up order for the customer.
            if (!empty($backorderItems)) {
                $backorder = $orderService->createBackorder($order, $backorderItems);
            }
        });

        // Generate message based on what was updated
        $messages = [];

        if ($quantitiesUpdated) {
            $messages[] = "Order items (price/quantity) updated";
        }

        if ($request->filled('status') && $request->input('status') !== $originalStatus) {
            $messages[] = "Order status changed to " . ucfirst($request->input('status'));
        }

        if ($request->filled('payment_status') && $request->input('payment_status') !== $originalPaymentStatus) {
            $messages[] = "Payment marked as " . ucfirst($request->input('payment_status'));
        }

        $documentUpdates = [];
        if ($request->hasFile('pi_file') || $request->filled('pi_link')) {
            $documentUpdates[] = 'PI';
        }
        if ($request->hasFile('invoice_file') || $request->filled('invoice_link')) {
            $documentUpdates[] = 'Invoice';
        }
        if ($request->hasFile('docket_file') || $request->filled('docket_link')) {
            $documentUpdates[] = 'Docket';
        }

        if (!empty($documentUpdates)) {
            $messages[] = implode(', ', $documentUpdates) . " updated";
        }

        if ($backorder) {
            $messages[] = "New order {$backorder->order_number} (paid) created for the short-supplied quantity";
        }

        $message = !empty($messages) ? implode(' and ', $messages) . "!" : 'Order updated successfully!';

        return back()->with('success', $message);
    }

    /**
     * Delete an order along with all its items.
     */
    public function destroy(Order $order)
    {
        $orderNumber = $order->order_number;

        // Remove any uploaded documents so they aren't left orphaned on disk.
        foreach (['pi_file', 'invoice_file', 'docket_file'] as $field) {
            if ($order->$field && file_exists(public_path($order->$field))) {
                @unlink(public_path($order->$field));
            }
        }

        // order_items are removed automatically via the FK cascadeOnDelete.
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Order {$orderNumber} has been deleted.");
    }
}
