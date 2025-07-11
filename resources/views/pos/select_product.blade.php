@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">🧾 Select Products for {{ $customer->name }}</h2>

<form action="{{ route('sales.store') }}" method="POST">
    @csrf
    <input type="hidden" name="customer_id" value="{{ $customer->id }}">

    <div class="mb-4">
        <label class="inline-flex items-center">
            <input type="checkbox" id="compactToggle" class="form-checkbox text-blue-600 mr-2">
            <span class="text-sm">Compact View</span>
        </label>
        <button type="button" onclick="copyFromPurchase()" class="ml-4 px-3 py-1 bg-green-500 text-white rounded">📋 Copy from Purchase</button>
    </div>

    <div class="space-y-6">
        @foreach($purchases as $party => $items)
        <div>
            <h3 class="font-semibold text-blue-800 mb-2">{{ $party }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($items as $index => $purchase)
                <div class="product-card p-4 bg-white rounded shadow-md space-y-2">
                    <input type="hidden" name="product_ids[]" value="{{ $purchase->product->id }}">
                    <input type="hidden" name="party_ids[]" value="{{ $purchase->party->id }}">

                    <div class="font-semibold text-gray-700">{{ $purchase->product->name }}</div>

                    <div class="flex space-x-2">
                        <input type="number" name="rates[]" step="0.01" class="rate w-1/3 border p-1" value="{{ $purchase->price }}" placeholder="Rate">
                        <input type="number" name="qtys[]" class="qty w-1/3 border p-1" placeholder="Qty">
                        <input type="text" class="amount w-1/3 border p-1 bg-gray-100" readonly placeholder="Amt">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6 text-right text-lg font-bold">
        Total: ₹<span id="grandTotal">0.00</span>
    </div>

    <div class="mt-6">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">💾 Submit Sale</button>
    </div>
</form>
@endsection

@section('scripts')
<script>
    const lastPrices = {}; // Store last edited price per product-party

    function updateTotals() {
        let total = 0;
        document.querySelectorAll('.product-card').forEach(card => {
            const rate = parseFloat(card.querySelector('.rate').value) || 0;
            const qty = parseFloat(card.querySelector('.qty').value) || 0;
            const amountField = card.querySelector('.amount');
            const amount = rate * qty;
            amountField.value = amount.toFixed(2);
            total += amount;
        });
        document.getElementById('grandTotal').textContent = total.toFixed(2);
    }

    function copyFromPurchase() {
        document.querySelectorAll('.product-card').forEach(card => {
            const rate = card.querySelector('.rate');
            const qty = card.querySelector('.qty');
            qty.value = 1;
            updateTotals();
        });
    }

    function toggleCompactView() {
        const isCompact = document.getElementById('compactToggle').checked;
        document.querySelectorAll('.product-card').forEach(card => {
            if (isCompact) {
                card.classList.add('p-2', 'text-sm');
            } else {
                card.classList.remove('p-2', 'text-sm');
            }
        });
    }

    document.addEventListener('input', e => {
        if (e.target.classList.contains('rate') || e.target.classList.contains('qty')) {
            updateTotals();
        }
    });

    document.getElementById('compactToggle').addEventListener('change', toggleCompactView);

    updateTotals(); // Initial
</script>
@endsection
