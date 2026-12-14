@if($order->notes)
    <div class="mt-4 p-4 rounded-lg border {{ $order->isPaidBackorder() ? 'bg-green-50 border-green-200' : 'bg-amber-50 border-amber-200' }}">
        <h4 class="text-sm font-bold text-gray-900 mb-1">Notes</h4>
        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $order->notes }}</p>
    </div>
@endif
