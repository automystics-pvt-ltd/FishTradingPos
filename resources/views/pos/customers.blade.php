@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold text-blue-700 mb-6">Select a Customer</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($customers as $customer)
            <form action="{{ route('customers.select', $customer->id) }}" method="POST" class="shadow-md bg-white p-6 rounded text-center">
                @csrf
                <button type="submit" class="w-full">
                    <div class="text-lg font-semibold text-black">{{ $customer->name }}</div>
                </button>
            </form>
        @endforeach
    </div>

    <div class="mt-6">
        <a href="{{ route('places.index') }}" class="text-blue-600 hover:underline">← Back to Places</a>
    </div>
@endsection
