@extends('layouts.admin')

@section('title', 'Edit Order - ' . $order->order_number)

@section('content')
<div class="p-6 bg-gray-50 min-h-full">
    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Order</h1>
            <p class="text-gray-600 mt-1">Order <strong>{{ $order->order_number }}</strong> · Placed {{ $order->created_at->format('d M Y \a\t h:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.invoice', $order) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                </svg>
                Download Proforma Invoice
            </a>
            <a href="{{ route('admin.orders.show', $order) }}" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold rounded-lg transition">
                ← Back to Details
            </a>
        </div>
    </div>

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Top: Items (2/3) + Status & Summary (1/3) -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
            <!-- Order Items -->
            <div class="xl:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">Order Items</h3>
                    <span class="text-xs text-gray-500">Editable: price (per piece) &amp; quantity</span>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
                                    <th class="px-3 py-3 text-left font-semibold">Product</th>
                                    <th class="px-3 py-3 text-center font-semibold">Per Box Qty</th>
                                    <th class="px-3 py-3 text-center font-semibold">Unit Price</th>
                                    <th class="px-3 py-3 text-center font-semibold">Quantity</th>
                                    <th class="px-3 py-3 text-center font-semibold">Delivered</th>
                                    <th class="px-3 py-3 text-center font-semibold">Total Qty</th>
                                    <th class="px-3 py-3 text-right font-semibold">Net Amt</th>
                                    <th class="px-3 py-3 text-right font-semibold">GST (18%)</th>
                                    <th class="px-3 py-3 text-right font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $gstRate = $order->gstRate(); @endphp
                                @foreach($order->items as $item)
                                    @php $lineGst = round($item->subtotal * $gstRate, 2); @endphp
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 item-row" data-per-box="{{ $item->product->qty_per_box ?? 1 }}">
                                        <td class="px-3 py-3 text-gray-900 font-semibold">{{ $item->product_name }}</td>
                                        <td class="px-3 py-3 text-center">
                                            <span class="inline-block px-2.5 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold">{{ $item->product->qty_per_box ?? '—' }}</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <input type="hidden" name="item_id[]" value="{{ $item->id }}">
                                            <div class="flex items-center justify-center gap-1">
                                                <span class="text-gray-500">₹</span>
                                                <input type="number" name="unit_price[]" min="0" step="0.01" value="{{ number_format($item->unit_price, 2, '.', '') }}"
                                                       oninput="recalcRow(this)"
                                                       class="price-input w-28 px-2 py-1.5 border border-gray-300 rounded-lg text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            </div>
                                            <p class="text-[10px] text-gray-400 mt-0.5 text-center">per piece</p>
                                        </td>
                                        <td class="px-3 py-3 text-center">
                                            <input type="number" name="quantity[]" min="1" max="10000" value="{{ $item->quantity }}"
                                                   oninput="recalcRow(this)"
                                                   class="qty-input w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <p class="text-[10px] text-gray-400 mt-0.5">boxes</p>
                                        </td>
                                        <td class="px-3 py-3 text-center">
                                            <input type="number" name="delivered_quantity[]" min="0" max="10000" value="{{ $item->delivered_quantity }}"
                                                   placeholder="Full" oninput="recalcGrandTotals()"
                                                   class="delivered-input w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            @if($item->pendingQty() > 0)
                                                <p class="text-[10px] text-amber-600 mt-0.5">{{ $item->pendingQty() }} moved</p>
                                            @else
                                                <p class="text-[10px] text-gray-400 mt-0.5">empty = full</p>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-center font-semibold text-gray-900">
                                            <span class="total-qty">{{ ($item->product->qty_per_box ?? 1) * $item->deliveredQty() }}</span>
                                        </td>
                                        <td class="px-3 py-3 text-right text-gray-900 whitespace-nowrap">₹<span class="line-subtotal">{{ number_format($item->subtotal, 2) }}</span></td>
                                        <td class="px-3 py-3 text-right text-gray-700 whitespace-nowrap">₹<span class="line-gst">{{ number_format($lineGst, 2) }}</span></td>
                                        <td class="px-3 py-3 text-right text-gray-900 font-bold whitespace-nowrap">₹<span class="line-total">{{ number_format($item->subtotal + $lineGst, 2) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 border-t-2 border-gray-300 font-bold text-gray-900">
                                    <td class="px-3 py-3" colspan="3">Total</td>
                                    <td class="px-3 py-3 text-center" id="grandTotalItems">{{ $order->items->sum('quantity') }}</td>
                                    <td class="px-3 py-3 text-center">{{ $order->items->sum(fn($item) => $item->deliveredQty()) }}</td>
                                    <td class="px-3 py-3 text-center"><span id="grandTotalQty">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</span></td>
                                    <td class="px-3 py-3 text-right whitespace-nowrap">₹<span id="grandSubtotal">{{ number_format($order->subtotal, 2) }}</span></td>
                                    <td class="px-3 py-3 text-right whitespace-nowrap">₹<span id="grandGst">{{ number_format($order->gstAmount(), 2) }}</span></td>
                                    <td class="px-3 py-3 text-right whitespace-nowrap text-green-700">₹<span id="grandLineTotal">{{ number_format($order->subtotal + $order->gstAmount(), 2) }}</span></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <p class="text-gray-500 text-xs mt-4">Total Qty and Subtotal (Price × Per Box × Quantity) update live as you type. Values are saved on <span class="font-semibold">Save Changes</span>.</p>
                    <p class="text-gray-500 text-xs mt-1"><span class="font-semibold">Delivered</span>: leave empty if delivered in full. If less, this order is billed on the delivered quantity and the remaining boxes go to a new order marked PAID.</p>
                    @include('orders._notes')
                </div>
            </div>

            <!-- Right column: Status + Summary -->
            <div class="space-y-6">
                <!-- Status -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Status</h3>
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Current:</p>
                        <span class="inline-block px-4 py-2 text-sm font-bold rounded-lg
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-900
                            @elseif($order->status === 'confirmed') bg-blue-100 text-blue-900
                            @elseif($order->status === 'shipped') bg-purple-100 text-purple-900
                            @elseif($order->status === 'delivered') bg-green-100 text-green-900
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-900
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Change Status To:</label>
                        <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Keep current --</option>
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mt-4">
                        <label for="payment_status" class="block text-sm font-semibold text-gray-700 mb-2">Payment Status:</label>
                        <select name="payment_status" id="payment_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                        @error('payment_status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Summary -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Items (boxes)</span>
                            <span class="font-semibold text-gray-900" id="sumItems">{{ $order->items->sum('quantity') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Qty (pieces)</span>
                            <span class="font-semibold text-gray-900" id="sumQty">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Net Amount</span>
                            <span class="font-semibold text-gray-900">₹<span id="sumSubtotal">{{ number_format($order->subtotal, 2) }}</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">GST (18%)</span>
                            <span class="font-semibold text-gray-900">₹<span id="sumGst">{{ number_format($order->gstAmount(), 2) }}</span></span>
                        </div>
                        <div class="flex justify-between items-center border-t border-gray-200 pt-3 mt-1">
                            <span class="text-base font-bold text-gray-900">Total (incl. GST)</span>
                            <span class="text-xl font-bold text-blue-600">₹<span id="sumTotal">{{ number_format($order->grandTotal(), 2) }}</span></span>
                        </div>
                        @unless($order->gstBillable())
                            <p class="text-[11px] text-amber-600">GST is billed to the customer once the order status is Confirmed.</p>
                        @endunless
                    </div>
                    <p class="text-[11px] text-gray-400 mt-3">Live preview — final amounts saved on submit.</p>
                </div>
            </div>
        </div>

        <!-- Documents (3 across) -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Documents</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- PI -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">PI (Proforma Invoice)</h4>
                    @if($order->pi_file)
                        <div class="p-2.5 mb-3 bg-blue-50 border border-blue-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-blue-900 truncate">✓ {{ basename($order->pi_file) }}</span>
                            <a href="{{ asset($order->pi_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @elseif($order->pi_link)
                        <div class="p-2.5 mb-3 bg-blue-50 border border-blue-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-blue-900">✓ Link saved</span>
                            <a href="{{ $order->pi_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @endif
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Upload PDF</label>
                    <input type="file" name="pi_file" accept=".pdf" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 mb-3">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Or add Link</label>
                    <input type="url" name="pi_link" placeholder="https://…" value="{{ old('pi_link', $order->pi_link) }}" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Invoice -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Invoice</h4>
                    @if($order->invoice_file)
                        <div class="p-2.5 mb-3 bg-green-50 border border-green-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-green-900 truncate">✓ {{ basename($order->invoice_file) }}</span>
                            <a href="{{ asset($order->invoice_file) }}" target="_blank" class="text-green-600 hover:text-green-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @elseif($order->invoice_link)
                        <div class="p-2.5 mb-3 bg-green-50 border border-green-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-green-900">✓ Link saved</span>
                            <a href="{{ $order->invoice_link }}" target="_blank" class="text-green-600 hover:text-green-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @endif
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Upload PDF</label>
                    <input type="file" name="invoice_file" accept=".pdf" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 mb-3">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Or add Link</label>
                    <input type="url" name="invoice_link" placeholder="https://…" value="{{ old('invoice_link', $order->invoice_link) }}" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Docket -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Docket No</h4>
                    @if($order->docket_file)
                        <div class="p-2.5 mb-3 bg-purple-50 border border-purple-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-purple-900 truncate">✓ {{ basename($order->docket_file) }}</span>
                            <a href="{{ asset($order->docket_file) }}" target="_blank" class="text-purple-600 hover:text-purple-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @elseif($order->docket_link)
                        <div class="p-2.5 mb-3 bg-purple-50 border border-purple-200 rounded-lg flex justify-between items-center">
                            <span class="text-xs text-purple-900">✓ Link saved</span>
                            <a href="{{ $order->docket_link }}" target="_blank" class="text-purple-600 hover:text-purple-800 text-xs font-semibold ml-2">View</a>
                        </div>
                    @endif
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Upload PDF</label>
                    <input type="file" name="docket_file" accept=".pdf" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 mb-3">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Or add Link</label>
                    <input type="url" name="docket_link" placeholder="https://…" value="{{ old('docket_link', $order->docket_link) }}" class="w-full text-sm px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- Action bar -->
        <div class="sticky bottom-0 bg-gray-50/95 backdrop-blur border-t border-gray-200 py-4 flex gap-4">
            <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-sm transition">
                Save Changes
            </button>
            <a href="{{ route('admin.orders.show', $order) }}" class="px-8 py-3 bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 font-bold rounded-lg transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    const GST_RATE = {{ \App\Models\Order::GST_RATE }};

    function money(n) {
        return n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalcRow(input) {
        recalcGrandTotals();
    }

    // GST is always calculated at 18% for the admin, live as prices/quantities change.
    function recalcGrandTotals() {
        const rate = GST_RATE;
        let totalItems = 0, totalQty = 0, grandSub = 0, grandGst = 0;

        document.querySelectorAll('.item-row').forEach(function (row) {
            const perBox = parseInt(row.dataset.perBox) || 1;
            const qty = parseInt(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            // Billed on delivered qty; empty (or >= ordered) = delivered in full.
            const deliveredRaw = row.querySelector('.delivered-input').value;
            const billedQty = deliveredRaw === '' ? qty : Math.min(parseInt(deliveredRaw) || 0, qty);

            const net = price * perBox * billedQty;
            const gst = Math.round(net * rate * 100) / 100;

            const totalQtyEl = row.querySelector('.total-qty');
            const subtotalEl = row.querySelector('.line-subtotal');
            const gstEl = row.querySelector('.line-gst');
            const lineTotalEl = row.querySelector('.line-total');
            if (totalQtyEl) totalQtyEl.textContent = perBox * billedQty;
            if (subtotalEl) subtotalEl.textContent = money(net);
            if (gstEl) gstEl.textContent = money(gst);
            if (lineTotalEl) lineTotalEl.textContent = money(net + gst);

            totalItems += qty;
            totalQty += perBox * billedQty;
            grandSub += net;
            grandGst += gst;
        });

        const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        setText('grandTotalItems', totalItems);
        setText('grandTotalQty', totalQty);
        setText('grandSubtotal', money(grandSub));
        setText('grandGst', money(grandGst));
        setText('grandLineTotal', money(grandSub + grandGst));
        setText('sumItems', totalItems);
        setText('sumQty', totalQty);
        setText('sumSubtotal', money(grandSub));
        setText('sumGst', money(grandGst));
        setText('sumTotal', money(grandSub + grandGst));
    }

    document.addEventListener('DOMContentLoaded', recalcGrandTotals);
</script>
@endsection
