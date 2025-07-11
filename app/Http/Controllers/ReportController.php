<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Party;
use App\Models\Customer;
use Elibyy\TCPDF\Facades\TCPDF;

class ReportController extends Controller
{
  public function itemReport(Request $request)
{
    $query = \App\Models\Sale::with(['product', 'party']);

    if ($request->from) {
        $query->whereDate('created_at', '>=', $request->from);
    }

    if ($request->to) {
        $query->whereDate('created_at', '<=', $request->to);
    }

    if ($request->filled('party_id')) {
        $query->where('party_id', $request->party_id);
    }

   $groupBy = $request->get('group_by', 'date'); // default to daily
$dateFormat = $groupBy === 'month' ? '%Y-%m' : '%Y-%m-%d';
$items = \App\Models\Sale::with(['product', 'party'])
    ->selectRaw('DATE(created_at) as date, party_id, product_id, rate, SUM(qty) as total_qty, SUM(amount) as total_amount')
    ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
    ->when($request->to, fn($q) => $q->whereDate('created_at', '<=', $request->to))
    ->when($request->party_id, fn($q) => $q->where('party_id', $request->party_id))
    ->groupBy('date', 'party_id', 'product_id', 'rate') // <- include 'rate' here
    ->orderBy('date', 'asc')
    ->get();



    $parties = \App\Models\Party::orderBy('name')->get();

    return view('reports.items', compact('items', 'parties'));
}


    public function itemReportPdf(Request $request)
    { $query = \App\Models\Sale::with(['product', 'party']);

    if ($request->from) {
        $query->whereDate('created_at', '>=', $request->from);
    }
    if ($request->to) {
        $query->whereDate('created_at', '<=', $request->to);
    }

   $items = \App\Models\Sale::with(['product', 'party'])
    ->selectRaw('DATE(created_at) as date, party_id, product_id, rate, SUM(qty) as total_qty, SUM(amount) as total_amount')
    ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
    ->when($request->to, fn($q) => $q->whereDate('created_at', '<=', $request->to))
    ->when($request->party_id, fn($q) => $q->where('party_id', $request->party_id))
    ->groupBy('date', 'party_id', 'product_id', 'rate') // <- include 'rate' here
    ->orderBy('date', 'asc')
    ->get();

        $pdf = Pdf::loadView('reports.pdf.items', compact('items', 'request'));
        return $pdf->download('item-sales-report.pdf');
    }

     public function customerReport(Request $request)
    {
        $sales = Sale::with('customer', 'product')
                    ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
                    ->when($request->to, fn($q) => $q->whereDate('created_at', '<=', $request->to))
                    ->when($request->customer, fn($q) => $q->whereHas('customer', fn($c) => $c->where('name', 'like', "%{$request->customer}%")))
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('reports.customers', compact('sales'));
    }

    public function customerReportPDF(Request $request)
    {
        $sales = Sale::with('customer', 'product')
                    ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
                    ->when($request->to, fn($q) => $q->whereDate('created_at', '<=', $request->to))
                    ->when($request->customer, fn($q) => $q->whereHas('customer', fn($c) => $c->where('name', 'like', "%{$request->customer}%")))
                    ->orderBy('created_at', 'desc')
                    ->get();

        $pdf = Pdf::loadView('reports.customers_pdf', compact('sales'));
        return $pdf->download('customer-report.pdf');
    }

    public function partyProductCustomerReport(Request $request)
{
    $query = Sale::with(['product', 'customer', 'party'])
        ->when($request->from, fn($q) => $q->whereDate('date', '>=', $request->from))
        ->when($request->to, fn($q) => $q->whereDate('date', '<=', $request->to))
        ->when($request->party_id, fn($q) => $q->where('party_id', $request->party_id))
        ->when($request->customer_id, fn($q) => $q->where('customer_id', $request->customer_id));

    $sales = $query->get()->map(function ($sale) {
        return (object)[
            'party_name' => $sale->party->name ?? '-',
            'product_name' => $sale->product->name ?? '-',
            'customer_name' => $sale->customer->name ?? '-',
            'rate' => $sale->rate,
            'qty' => $sale->qty,
            'amount' => $sale->rate * $sale->qty,
        ];
    });

    return view('reports.party_product_customer', [
        'sales' => $sales,
        'parties' => Party::all(),
        'customers' => Customer::all(),
    ]);
}
public function partyProductCustomerReportPdf(Request $request)
{
    $sales = Sale::with(['product', 'customer', 'party'])->get();

    $parties = Party::all();
    $customers = Customer::all();

    $pdf = Pdf::loadView('reports.party_product_customer_pdf', compact('sales', 'parties', 'customers'));
    return $pdf->download('party_product_customer_report.pdf');
}

}
