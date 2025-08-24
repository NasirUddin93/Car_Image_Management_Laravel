@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Edit Car</h2>

{{-- Car Info Update Form --}}
<form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    {{-- Car Name --}}
    <div>
        <label class="block text-gray-700">Car Name</label>
        <input type="text" name="name" value="{{ old('name', $car->name) }}" 
               class="w-full border rounded-lg p-2" required>
    </div>

    {{-- Existing Photos with Delete --}}
    <div>
        <label class="block text-gray-700 mb-2">Existing Photos</label>
        <div class="flex flex-wrap gap-4">
            @foreach($car->photos as $photo)
                <div class="relative w-32 h-32 border rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/'.$photo->photo) }}" 
                         class="w-full h-full object-cover">
                    <button type="button" 
                        class="absolute top-1 right-1 bg-red-600 text-white text-sm px-1 rounded delete-photo"
                        data-id="{{ $photo->id }}">
                        X
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Add New Photos --}}
    <div>
        <label class="block text-gray-700 mb-2">Add New Photos</label>
        <input type="file" name="photos[]" id="photos" multiple 
               class="w-full border rounded-lg p-2">
        <div id="preview" class="flex flex-wrap gap-4 mt-2"></div>
    </div>

    <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        Update Car
    </button>
</form>

{{-- Preview New Images --}}
<script>
document.getElementById('photos').addEventListener('change', function(event) {
    let preview = document.getElementById('preview');
    preview.innerHTML = '';
    Array.from(event.target.files).forEach(file => {
        let reader = new FileReader();
        reader.onload = e => {
            let img = document.createElement('img');
            img.src = e.target.result;
            img.className = "w-20 h-20 object-cover rounded border";
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>

{{-- AJAX Delete Photo --}}
<script>
document.querySelectorAll('.delete-photo').forEach(button => {
    button.addEventListener('click', function() {
        let photoId = this.dataset.id;
        let parentDiv = this.closest('div');

        if(confirm('Are you sure you want to delete this photo?')) {
            fetch(`/cars/photo/${photoId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    parentDiv.remove();
                } else {
                    alert('Failed to delete photo.');
                }
            });
        }
    });
});
</script>
@endsection
