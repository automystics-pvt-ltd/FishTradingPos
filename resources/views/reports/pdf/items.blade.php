<h2>Item-wise Sales Report</h2>
@if($request->from && $request->to)
<p>From: {{ $request->from }} To: {{ $request->to }}</p>
@endif
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Product</th>
            <th>Total Qty</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $row)
        <tr>
            <td>{{ $row->product->name }}</td>
            <td>{{ $row->total_qty }}</td>
            <td>₹{{ number_format($row->total_amount, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('reports.items.pdf', request()->all()) }}" class="bg-red-500 text-white px-4 py-1 rounded">Download PDF</a>
