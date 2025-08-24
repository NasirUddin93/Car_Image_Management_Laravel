@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-xl">
    <h2 class="text-2xl font-bold mb-4">Add New Car</h2>

    <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <input type="text" name="name" placeholder="Car Name" class="border p-2 rounded" required>
            <input type="text" name="brand" placeholder="Brand" class="border p-2 rounded" required>
            <input type="text" name="model" placeholder="Model" class="border p-2 rounded" required>
            <input type="text" name="vin" placeholder="VIN" class="border p-2 rounded" required>
            <input type="number" step="0.01" name="price" placeholder="Price" class="border p-2 rounded" required>
        </div>

        <div class="mt-4">
            <label class="block font-medium">Car Photos (Multiple)</label>
            <input type="file" name="photos[]" id="photos" multiple class="border p-2 rounded">
        </div>

        <div id="preview" class="flex gap-2 mt-2"></div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded mt-4 hover:bg-blue-600">Save</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#photos').on('change', function() {
    $('#preview').empty();
    for (let file of this.files) {
        let reader = new FileReader();
        reader.onload = function(e) {
            $('#preview').append('<img src="'+e.target.result+'" class="w-20 h-20 object-cover rounded border">');
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
