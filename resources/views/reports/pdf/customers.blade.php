<h2>Customer-wise Sales Report</h2>
@if(request('from') && request('to'))
    <p><strong>From:</strong> {{ request('from') }} &nbsp; <strong>To:</strong> {{ request('to') }}</p>
@endif

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>Date</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Rate (₹)</th>
            <th>Qty</th>
            <th>Amount (₹)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sales as $sale)
            <tr>
                <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('d-m-Y') }}</td>
                <td>{{ $sale->customer->name }}</td>
                <td>{{ $sale->product->name }}</td>
                <td>{{ $sale->rate }}</td>
                <td>{{ $sale->qty }}</td>
                <td>{{ number_format($sale->amount, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
