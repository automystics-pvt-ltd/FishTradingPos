@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-blue-700">Select a Product</h1>

    <form method="POST" action="{{ route('sales.store') }}">
        @csrf
        <input type="hidden" name="customer_id" value="{{ $customer_id }}">

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-6">
            @foreach($products as $product)
                <label class="block bg-white p-4 rounded shadow hover:bg-yellow-100 text-center cursor-pointer">
                    <input type="radio" name="product_id" value="{{ $product->id }}" required>
                    <div class="text-lg font-semibold mt-2">{{ $product->name }}</div>
                    <div class="text-sm text-gray-600">₹ {{ $product->rate }}/kg</div>
                </label>
            @endforeach
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Quantity (kg)</label>
            <input type="number" name="qty" step="0.01" min="0.1" required
                   class="w-full px-3 py-2 border rounded" placeholder="Enter quantity in kg">
        </div>

        <div class="flex justify-between">
            <a href="{{ route('places') }}" class="text-blue-500 underline">← Back</a>
            <button type="submit"
                    class="bg-green-600 text-white font-bold px-4 py-2 rounded hover:bg-green-700">
                Save Sale
            </button>
        </div>
    </form>
@endsection
