@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded shadow p-4 max-w-7xl mx-auto">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Customer-wise Sales Report</h2>

        <form method="GET" action="{{ route('reports.customers') }}" class="flex flex-col md:flex-row md:items-center gap-3 mb-4">
            <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto">
                <label class="flex items-center gap-2">
                    <span class="text-sm">From:</span>
                    <input type="date" name="from" class="border rounded p-1 w-full md:w-auto" value="{{ request('from') }}">
                </label>
                <label class="flex items-center gap-2">
                    <span class="text-sm">To:</span>
                    <input type="date" name="to" class="border rounded p-1 w-full md:w-auto" value="{{ request('to') }}">
                </label>
                <label class="flex items-center gap-2">
                    <span class="text-sm">Customer:</span>
                    <input type="text" name="customer" class="border rounded p-1 w-full md:w-64" placeholder="Start typing..." value="{{ request('customer') }}">
                </label>
            </div>

            <div class="flex flex-col md:flex-row gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
                <a href="{{ route('reports.customers.pdf', request()->query()) }}" class="bg-red-600 text-white px-4 py-2 rounded inline-flex items-center">
                    ⬇️ Download PDF
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full table-auto border border-gray-300 text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="border px-2 py-1">Date</th>
                        <th class="border px-2 py-1">Customer</th>
                        <th class="border px-2 py-1">Product</th>
                        <th class="border px-2 py-1 text-right">Rate (₹)</th>
                        <th class="border px-2 py-1 text-right">Qty</th>
                        <th class="border px-2 py-1 text-right">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td class="border px-2 py-1">{{ $sale->created_at->format('d-m-Y') }}</td>
                            <td class="border px-2 py-1">{{ $sale->customer->name ?? '-' }}</td>
                            <td class="border px-2 py-1">{{ $sale->product->name ?? '-' }}</td>
                            <td class="border px-2 py-1 text-right">{{ number_format($sale->rate, 2) }}</td>
                            <td class="border px-2 py-1 text-right">{{ $sale->qty }}</td>
                            <td class="border px-2 py-1 text-right">{{ number_format($sale->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">No sales found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
