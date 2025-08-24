@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center">
    <div class="text-center">
        <h1 class="text-4xl font-bold">Welcome to Car Image Management</h1>
        <p class="mt-4 text-lg">This is a simple application to manage your car images.</p>
        <div class="mt-8">
            <a href="{{ route('cars.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-full hover:bg-blue-600">View Cars</a>
        </div>
    </div>
</div>
@endsection