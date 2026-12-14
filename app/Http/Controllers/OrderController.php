<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {
    }

    /**
     * Show checkout review (no form)
     */
    public function checkout()
    {
        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return redirect('/cart')->with('warning', 'Your cart is empty');
        }

        $totals = $this->cartService->getCartTotals();
        $user = Auth::user();

        return view('checkout.index', [
            'cart' => $cart,
            'totals' => $totals,
            'user' => $user,
        ]);
    }

    /**
     * Store order directly with user's delivery address
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect('/cart')->with('warning', 'Your cart is empty');
        }

        if (!$user->delivery_address) {
            return redirect('/checkout')->with('error', 'Please update your delivery address in your profile first');
        }

        // Use user's delivery address from profile
        $orderData = [
            'address' => $user->delivery_address,
            'city' => 'N/A',
            'state' => 'N/A',
            'zip' => 'N/A',
            'phone' => 'N/A',
        ];

        // Always use COD (Cash on Delivery) - no payment method selection
        $order = $this->orderService->createOrder(
            $cart->items,
            $orderData,
            'cod'
        );

        $this->cartService->clear();

        return redirect()->route('orders.confirmation', $order);
    }

    /**
     * Show order confirmation
     */
    public function confirmation(Order $order)
    {
        // Verify the order belongs to the logged-in user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('orders.confirmation', ['order' => $order]);
    }

    /**
     * List orders for current user
     */
    public function index()
    {
        $orders = Auth::user()->orders()->with('items.product')->latest()->paginate(10);

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        // Verify the order belongs to the logged-in user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load('items.product');

        return view('orders.show', ['order' => $order]);
    }

    /**
     * Download order invoice as PDF
     */
    public function invoice(Order $order)
    {
        // Verify the order belongs to the logged-in user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Prices aren't finalised while the order is pending, so the proforma
        // isn't available to the customer yet.
        if ($order->status === 'pending') {
            return redirect()
                ->route('orders.show', $order)
                ->with('info', 'The proforma invoice will be available once your order is confirmed.');
        }

        $order->load('items.product', 'user');

        $pdf = Pdf::loadView('orders.invoice', ['order' => $order]);

        return $pdf->download('Proforma-Invoice-' . $order->order_number . '.pdf');
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        // Verify the order belongs to the logged-in user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        try {
            $this->orderService->cancel($order);
            return back()->with('success', 'Order cancelled successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
