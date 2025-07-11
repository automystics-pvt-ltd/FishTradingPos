@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-4 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-center text-blue-700">Customer Master</h1>

    {{-- Add New Customer Form --}}
    <form action="{{ route('customers.store') }}" method="POST" class="mb-4 grid grid-cols-2 md:grid-cols-3 gap-2">
        @csrf
        <input type="text" name="name" class="border rounded p-2" placeholder="Customer Name" required>
        <select name="place_id" class="border rounded p-2" required>
            <option value="">Select Place</option>
            @foreach ($places as $place)
                <option value="{{ $place->id }}">{{ $place->name }}</option>
            @endforeach
        </select>
        <input type="text" name="mobile" class="border rounded p-2" placeholder="Mobile">
        <input type="text" name="aadhaar" class="border rounded p-2" placeholder="Aadhaar No.">
        <input type="text" name="reference" class="border rounded p-2" placeholder="Reference">
        <input type="text" name="address" class="border rounded p-2 col-span-2 md:col-span-1" placeholder="Address">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded col-span-2 md:col-span-1">Add</button>
    </form>

    {{-- Customer Table --}}
    <table class="w-full table-auto border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-2 py-1">#</th>
                <th class="border px-2 py-1">Name</th>
                <th class="border px-2 py-1">Place</th>
                <th class="border px-2 py-1">Mobile</th>
                <th class="border px-2 py-1">Aadhaar</th>
                <th class="border px-2 py-1">Address</th>
                <th class="border px-2 py-1">Reference</th>
                <th class="border px-2 py-1 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $index => $customer)
            <tr>
                <td class="border px-2 py-1">{{ $index + 1 }}</td>
                <td class="border px-2 py-1">
                    <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="flex items-center gap-1">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $customer->name }}" class="border p-1 w-full">
                </td>
                <td class="border px-2 py-1">
                        <select name="place_id" class="border p-1 w-full">
                            @foreach ($places as $place)
                                <option value="{{ $place->id }}" @selected($customer->place_id == $place->id)>
                                    {{ $place->name }}
                                </option>
                            @endforeach
                        </select>
                </td>
                <td class="border px-2 py-1">
                        <input type="text" name="mobile" value="{{ $customer->mobile }}" class="border p-1 w-full">
                </td>
                <td class="border px-2 py-1">
                        <input type="text" name="aadhaar" value="{{ $customer->aadhaar }}" class="border p-1 w-full">
                </td>
                <td class="border px-2 py-1">
                        <input type="text" name="address" value="{{ $customer->address }}" class="border p-1 w-full">
                </td>
                <td class="border px-2 py-1">
                        <input type="text" name="reference" value="{{ $customer->reference }}" class="border p-1 w-full">
                </td>
                <td class="border px-2 py-1 text-right whitespace-nowrap">
                        <button type="submit" class="text-green-600 text-sm">💾</button>
                    </form>

                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline-block ml-1" onsubmit="return confirm('Delete this customer?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 text-sm">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
