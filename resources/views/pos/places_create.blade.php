@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Add New Place</h2>

<form method="POST" action="{{ route('places.store') }}">
    @csrf
    <label class="block mb-2">Place Name:</label>
    <input type="text" name="name" class="border px-3 py-2 rounded w-full mb-4" required>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
