@extends('layouts.app')

@section('content')
<div class="p-4 max-w-7xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-blue-700 text-center">Item-wise Sales Report</h2>

    <form method="GET" class="mb-6 flex flex-wrap gap-4 items-center justify-center bg-gray-50 p-4 rounded shadow">
        <!-- Date filters -->
        <div class="flex flex-col sm:flex-row items-center gap-2">
            <label for="from" class="text-sm font-medium">From:</label>
            <input type="date" id="from" name="from" value="{{ request('from') }}"
                   class="border px-2 py-1 rounded w-40">
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-2">
            <label for="to" class="text-sm font-medium">To:</label>
            <input type="date" id="to" name="to" value="{{ request('to') }}"
                   class="border px-2 py-1 rounded w-40">
        </div>

        <!-- Party dropdown -->
        <div class="flex flex-col sm:flex-row items-center gap-2">
            <label for="party_id" class="text-sm font-medium">Party:</label>
            <select id="party_id" name="party_id" class="border px-2 py-1 rounded w-48">
                <option value="">-- All Parties --</option>
                @foreach($parties as $party)
                    <option value="{{ $party->id }}" {{ request('party_id') == $party->id ? 'selected' : '' }}>
                        {{ $party->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Group By -->
        <div class="flex flex-col sm:flex-row items-center gap-2">
            <label for="group_by" class="text-sm font-medium">Group By:</label>
            <select name="group_by" id="group_by" class="border px-2 py-1 rounded w-32">
                <option value="date" {{ request('group_by') == 'date' ? 'selected' : '' }}>Daily</option>
                <option value="month" {{ request('group_by') == 'month' ? 'selected' : '' }}>Monthly</option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            Filter
        </button>
    </form>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full table-auto text-sm border border-gray-300">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-4 py-2 text-left">Date</th>
                    <th class="border px-4 py-2 text-left">Party Name</th>
                    <th class="border px-4 py-2 text-left">Product</th>
                    <th class="border px-4 py-2 text-right">Sale Price (₹)</th>
                    <th class="border px-4 py-2 text-right">Total Qty</th>
                    <th class="border px-4 py-2 text-right">Total Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="border px-4 py-2">
                            @if(request('group_by') === 'month')
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $row->date)->format('F Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($row->date)->format('d-m-Y') }}
                            @endif
                        </td>
                        <td class="border px-4 py-2">{{ $row->party->name ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $row->product->name ?? '-' }}</td>
                        <td class="border px-4 py-2 text-right">₹{{ number_format($row->rate, 2) }}</td>
                        <td class="border px-4 py-2 text-right">{{ $row->total_qty }}</td>
                        <td class="border px-4 py-2 text-right">₹{{ number_format($row->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">No records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('reports.items.pdf', request()->only(['from', 'to', 'party_id', 'group_by'])) }}"
           class="inline-block bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700 transition">
            ⬇ Download PDF
        </a>
    </div>
</div>
@endsection
