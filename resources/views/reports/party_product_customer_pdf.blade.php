<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Party-wise Product Report</title>
   <style>
    @font-face {
        font-family: 'tamil';
        src: url("{{ storage_path('fonts/NotoSansTamil-Regular.ttf') }}") format("truetype");
    }

    body {
        font-family: 'tamil', sans-serif;
    }
</style>


    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        .text-right {
            text-align: right;
        }
        .heading {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }
        .subheading {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
    <h2>அண்ணா மீன் மார்க்கெட் வியாபாரிகள் சங்கம்</h2>

</head>
<body>
    <div class="heading">Party-wise Product Customer Report</div>
    <div class="subheading">
        @if(request('from') && request('to'))
            From: {{ \Carbon\Carbon::parse(request('from'))->format('d-m-Y') }}
            To: {{ \Carbon\Carbon::parse(request('to'))->format('d-m-Y') }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Party</th>
                <th>Product</th>
                <th>Rate</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Customer</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grandTotal = 0;
            @endphp
            @foreach ($sales as $row)
                <tr>
                    <td>{{ $row->party->name ?? '-' }}</td>
                    <td>{{ $row->product->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($row->rate, 2) }}</td>
                    <td class="text-right">{{ $row->qty }}</td>
                    <td class="text-right">{{ number_format($row->qty * $row->rate, 2) }}</td>
                    <td>{{ $row->customer->name ?? '-' }}</td>
                </tr>
                @php
                    $grandTotal += $row->qty * $row->rate;
                @endphp
            @endforeach
            <tr>
                <th colspan="4" class="text-right">Grand Total</th>
                <th class="text-right">₹{{ number_format($grandTotal, 2) }}</th>
                <th></th>
            </tr>
        </tbody>
    </table>
</body>
</html>
