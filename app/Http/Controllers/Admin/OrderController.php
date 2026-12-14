<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;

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
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'nullable|in:pending,confirmed,shipped,delivered,cancelled',
            'quantity' => 'nullable|array',
            'quantity.*' => 'integer|min:1|max:10000',
            'unit_price' => 'nullable|array',
            'unit_price.*' => 'numeric|min:0',
            'item_id' => 'nullable|array',
        ]);

        $data = [];
        $quantitiesUpdated = false;

        // Handle quantity updates for order items
        if ($request->filled('item_id') && $request->filled('quantity')) {
            $itemIds = $request->input('item_id');
            $quantities = $request->input('quantity');
            $prices = $request->input('unit_price', []);

            $newSubtotal = 0;
            foreach ($itemIds as $index => $itemId) {
                $quantity = $quantities[$index];
                $item = OrderItem::find($itemId);

                if ($item && $item->order_id === $order->id) {
                    $perBox = $item->product?->qty_per_box ?? 1;

                    // Update unit price (per piece) if the admin edited it
                    if (isset($prices[$index]) && $prices[$index] !== '') {
                        $item->unit_price = $prices[$index];
                    }

                    $item->quantity = $quantity;
                    $item->subtotal = $item->unit_price * $perBox * $quantity;
                    $item->save();
                    $newSubtotal += $item->subtotal;
                    $quantitiesUpdated = true;
                }
            }

            // Update order subtotal and total_amount
            if ($quantitiesUpdated) {
                $data['subtotal'] = $newSubtotal;
                $data['total_amount'] = $newSubtotal + $order->shipping_fee;
            }
        }

        // Handle status update
        if ($request->filled('status')) {
            $data['status'] = $request->input('status');
        }

        // Handle PI uploads and links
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

        // Update order with new data
        if (!empty($data)) {
            $order->update($data);
        }

        // Generate message based on what was updated
        $messages = [];

        if ($quantitiesUpdated) {
            $messages[] = "Order items (price/quantity) updated";
        }

        if ($request->filled('status') && $request->input('status') !== $order->getOriginal('status')) {
            $messages[] = "Order status changed to " . ucfirst($request->input('status'));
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

        $message = !empty($messages) ? implode(' and ', $messages) . "!" : 'Order updated successfully!';

        return back()->with('success', $message);
    }
}
