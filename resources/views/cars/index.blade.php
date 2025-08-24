@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Car List</h1>
        <a href="{{ route('cars.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
           + Add New Car
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full border border-gray-300 bg-white shadow rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-3 border-b">#</th>
                <th class="p-3 border-b">Car Name</th>
                <th class="p-3 border-b">Brand</th>
                <th class="p-3 border-b">Model</th>
                <th class="p-3 border-b">VIN</th>
                <th class="p-3 border-b">Price</th>
                <th class="p-3 border-b">Photos</th>
                <th class="p-3 border-b text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cars as $car)
            <tr class="hover:bg-gray-50">
                <td class="p-3 border-b">{{ $loop->iteration }}</td>
                <td class="p-3 border-b font-semibold">{{ $car->name }}</td>
                <td class="p-3 border-b">{{ $car->brand }}</td>
                <td class="p-3 border-b">{{ $car->model }}</td>
                <td class="p-3 border-b">{{ $car->vin }}</td>
                <td class="p-3 border-b">${{ number_format($car->price, 2) }}</td>
                <td class="p-3 border-b">
                    <div class="flex gap-1">
                        @foreach($car->photos as $photo)
                            <img src="{{ asset('storage/'.$photo->photo) }}" 
                                 alt="Car Photo" 
                                 class="w-12 h-12 object-cover rounded border">
                        @endforeach
                    </div>
                </td>
                <td class="p-3 border-b text-center">
                    <a href="{{ route('cars.show', $car->id) }}" 
                       class="text-blue-500 hover:underline mr-2">View</a>
                    <a href="{{ route('cars.edit', $car->id) }}" 
                       class="text-yellow-500 hover:underline mr-2">Edit</a>
                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-red-500 hover:underline"
                                onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="p-4 text-center text-gray-500">
                    No cars found. 
                    <a href="{{ route('cars.create') }}" class="text-blue-500 underline">Add one</a>.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
