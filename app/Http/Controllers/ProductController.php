<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('masters.products', compact('products'));
    }
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'place_id' => 'required|exists:places,id',
        'mobile' => 'nullable|string|max:15',
        'aadhaar_number' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'reference' => 'nullable|string|max:255',
    ]);

    Customer::create($request->all());

    return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
}


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'rate' => 'required|numeric|min:0'
        ]);

        $product->update([
            'name' => $request->name,
            'rate' => $request->rate
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
