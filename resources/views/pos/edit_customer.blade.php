@extends('layouts.app')

@section('content')
    <h2 class="text-xl font-bold mb-4">Edit Customer</h2>

    <form method="POST" action="{{ route('customers.update', $customer->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Customer Name</label>
            <input type="text" name="name" value="{{ $customer->name }}" class="w-full border px-3 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection
