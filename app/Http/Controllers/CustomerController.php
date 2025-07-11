<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Place;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $places = Place::all();
$customers = Customer::with('place')->latest()->get();

return view('masters.customers', compact('customers', 'places'));

    }
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'place_id' => 'required|exists:places,id',
        'mobile' => 'nullable|string|max:20',
        'aadhaar' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'reference' => 'nullable|string|max:255',
    ]);

    $customer = \App\Models\Customer::findOrFail($id);

    $customer->update([
        'name' => $request->name,
        'place_id' => $request->place_id,
        'mobile' => $request->mobile,
        'aadhaar' => $request->aadhaar,
        'address' => $request->address,
        'reference' => $request->reference,
    ]);

    return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'place_id' => 'nullable|exists:places,id',
            'new_place' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'aadhaar' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ]);

        if ($request->filled('new_place')) {
            $place = Place::firstOrCreate(['name' => $request->new_place]);
            $validated['place_id'] = $place->id;
        }

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer added');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted');
    }
}
