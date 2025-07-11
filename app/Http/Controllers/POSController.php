<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Party;
use App\Models\Purchase;
use App\Models\Sale;

class POSController extends Controller
{
    public function selectPlace()
    {
        $places = Place::all();
        return view('pos.places', compact('places'));
    }

    public function selectCustomer($place_id)
    {
        session(['selected_place_id' => $place_id]);
        $customers = Customer::where('place_id', $place_id)->get();
        return view('pos.customers', compact('customers', 'place_id'));
    }

    public function selectProduct($customerId)
    {
        $placeId = session('selected_place_id');
        $customer = Customer::findOrFail($customerId);


      $purchases = Purchase::with(['product', 'party'])->get()
    ->groupBy(function ($purchase) {
        return $purchase->party->name;
    });
    

return view('pos.select_product', compact('purchases', 'customer'));

    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'party_ids' => 'required|array',
            'rates' => 'required|array',
            'qtys' => 'required|array',
        ]);

        $customerId = $request->customer_id;
        $productIds = $request->product_ids;
        $partyIds = $request->party_ids;
        $rates = $request->rates;
        $qtys = $request->qtys;
        $placeId = session('selected_place_id');

        foreach ($productIds as $i => $productId) {
            $rate = floatval($rates[$i]);
            $qty = floatval($qtys[$i]);
            $partyId = $partyIds[$i];

            if ($qty > 0) {
                Sale::create([
                    'place_id' => $placeId,
                    'customer_id' => $customerId,
                    'product_id' => $productId,
                    'party_id' => $partyId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => $qty * $rate,
                ]);
            }
        }

        return redirect()->route('places')->with('success', 'Sale saved successfully!');
    }
}
