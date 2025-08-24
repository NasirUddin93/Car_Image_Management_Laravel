@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $car->name }} Details</h1>
        <a href="{{ route('cars.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
           Back to List
        </a>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <p><span class="font-semibold">Brand:</span> {{ $car->brand }}</p>
            <p><span class="font-semibold">Model:</span> {{ $car->model }}</p>
            <p><span class="font-semibold">VIN:</span> {{ $car->vin }}</p>
            <p><span class="font-semibold">Price:</span> ${{ number_format($car->price, 2) }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach($car->photos as $photo)
                <img src="{{ asset('storage/'.$photo->photo) }}" 
                     alt="Car Photo" 
                     class="w-32 h-32 object-cover rounded border">
            @endforeach
        </div>
    </div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('cars.edit', $car->id) }}" 
           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
           Edit
        </a>

        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Delete
            </button>
        </form>
    </div>
</div>
@endsection
