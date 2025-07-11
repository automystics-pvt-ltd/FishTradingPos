@extends('layouts.app')

@section('content')
<div class="p-4 max-w-7xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-center text-blue-700">Party-wise Product Sales Report</h2>

    <!-- Filter Form -->
    <form method="GET" class="flex flex-wrap gap-4 justify-center items-end bg-white p-4 rounded shadow mb-6">
        <div class="flex flex-col">
            <label for="from">From:</label>
            <input type="date" name="from" id="from" class="border rounded p-2" value="{{ request('from') }}">
        </div>
        <div class="flex flex-col">
            <label for="to">To:</label>
            <input type="date" name="to" id="to" class="border rounded p-2" value="{{ request('to') }}">
        </div>
        <div class="flex flex-col">
            <label for="party_id">Party:</label>
            <select name="party_id" id="party_id" class="border rounded p-2">
                <option value="">-- All Parties --</option>
                @foreach($parties as $party)
                    <option value="{{ $party->id }}" {{ request('party_id') == $party->id ? 'selected' : '' }}>
                        {{ $party->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col">
            <label for="customer_id">Customer:</label>
            <select name="customer_id" id="customer_id" class="border rounded p-2">
                <option value="">-- All Customers --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Filter
        </button>
        <a href="{{ route('reports.party-product-customer.pdf', request()->all()) }}" target="_blank"
           class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            ⬇ PDF
        </a>
    </form>

    <!-- Report Table -->
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full table-auto text-sm border border-gray-300">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-4 py-2">Party</th>
                    <th class="border px-4 py-2">Product</th>
                    <th class="border px-4 py-2">Customer</th>
                    <th class="border px-4 py-2 text-right">Rate (₹)</th>
                    <th class="border px-4 py-2 text-right">Qty</th>
                    <th class="border px-4 py-2 text-right">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @forelse ($sales as $row)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $row->party_name }}</td>
                        <td class="border px-4 py-2">{{ $row->product_name }}</td>
                        <td class="border px-4 py-2">{{ $row->customer_name }}</td>
                        <td class="border px-4 py-2 text-right">{{ number_format($row->rate, 2) }}</td>
                        <td class="border px-4 py-2 text-right">{{ $row->qty }}</td>
                        <td class="border px-4 py-2 text-right">{{ number_format($row->amount, 2) }}</td>
                    </tr>
                    @php $grandTotal += $row->amount; @endphp
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">No records found</td>
                    </tr>
                @endforelse
                <tr class="bg-gray-200 font-semibold">
                    <td colspan="5" class="text-right px-4 py-2">Grand Total (₹)</td>
                    <td class="text-right px-4 py-2">{{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
