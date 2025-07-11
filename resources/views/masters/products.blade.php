@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded shadow p-4 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-4 text-center text-blue-700">Product Master</h1>

        <form action="{{ route('products.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="name" class="border rounded p-2 w-full sm:w-1/2" placeholder="Product name" required>
                <input type="number" step="0.01" name="rate" class="border rounded p-2 w-full sm:w-1/4" placeholder="Rate" required>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full sm:w-auto">Add</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-300 rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1">#</th>
                        <th class="border px-2 py-1">Name</th>
                        <th class="border px-2 py-1">Rate (₹)</th>
                        <th class="border px-2 py-1 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $product)
                    <tr>
                        <td class="border px-2 py-1 text-center">{{ $index + 1 }}</td>
                        <td class="border px-2 py-1">
                            <form action="{{ route('products.update', $product->id) }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $product->name }}" class="border p-1 w-full">
                        </td>
                        <td class="border px-2 py-1">
                                <input type="number" name="rate" step="0.01" value="{{ $product->rate }}" class="border p-1 w-full">
                        </td>
                        <td class="border px-2 py-1 text-right flex justify-end items-center gap-2">
                                <button type="submit" class="text-green-600">💾</button>
                            </form>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
