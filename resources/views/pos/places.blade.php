@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-blue-700">Select a Place</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-4">
        @foreach($places as $place)
            <a href="{{ route('places.select', $place->id) }}"
               class="bg-white shadow hover:shadow-lg px-8 py-4 rounded text-lg font-bold text-center min-w-[200px]">
                {{ $place->name }}
            </a>
        @endforeach
    </div>
@endsection
