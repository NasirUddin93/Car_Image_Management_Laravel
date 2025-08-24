<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\CarPhoto;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::with('photos')->get();
        return view('cars.index',compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'vin' => 'required|unique:cars,vin',
            'price' => 'required|numeric',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $car = Car::create($request->only('name', 'brand', 'model', 'vin', 'price'));

        if($request->hasFile('photos')){
            foreach($request->file('photos') as $photo){
                $path = $photo->store('car_photos', 'public');
                $car->photos()->create(['photo' => $path]);
            }
        }

        return redirect()->route('cars.index')->with('success','Car created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::with('photos')->findOrFail($id);
        return view('cars.show',compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::with('photos')->findOrFail($id);
        return view('cars.edit',compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Car $car)
    // {
    //     // 1. Validate input
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'brand' => 'required|string|max:255',
    //         'model' => 'required|string|max:255',
    //         'vin' => 'required|string|unique:cars,vin,' . $car->id,
    //         'price' => 'required|numeric',
    //         'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048', // optional new images
    //     ]);

    //     // 2. Update car details
    //     $car->update($request->only('name', 'brand', 'model', 'vin', 'price'));

    //     // 3. Add new photos if uploaded (existing photos remain)
    //     if ($request->hasFile('photos')) {
    //         foreach ($request->file('photos') as $photo) {
    //             $path = $photo->store('car_photos', 'public'); // store in storage/app/public/car_photos
    //             CarPhoto::create([
    //                 'car_id' => $car->id,
    //                 'photo' => $path,
    //             ]);
    //         }
    //     }

    //     // 4. Redirect with success message
    //     return redirect()->route('cars.index')
    //                     ->with('success', 'Car updated successfully. Existing photos kept, new photos added.');
    // }

// public function update(Request $request, Car $car)
// {
//     $validated = $request->validate([
//         'name' => 'required|string|max:255',
//         'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
//     ]);

//     // Update car fields
//     $car->update([
//         'name' => $validated['name'],
//         // other fields...
//     ]);

//     // Delete selected photos
//     if ($request->filled('delete_photos')) {
//         foreach ($request->delete_photos as $photoId) {
//             $photo = CarPhoto::find($photoId);
//             if ($photo) {
//                 Storage::disk('public')->delete($photo->photo);
//                 $photo->delete();
//             }
//         }
//     }

//     // Add new photos
//     if ($request->hasFile('photos')) {
//         foreach ($request->file('photos') as $file) {
//             $path = $file->store('cars', 'public');
//             CarPhoto::create([
//                 'car_id' => $car->id,
//                 'photo' => $path,
//             ]);
//         }
//     }

//     return redirect()->route('cars.show', $car->id)
//                      ->with('success', 'Car updated successfully.');
// }


    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $car->update([
            'name' => $validated['name'],
        ]);

        // Add new photos if any
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('cars', 'public');
                CarPhoto::create([
                    'car_id' => $car->id,
                    'photo' => $path,
                ]);
            }
        }

        return redirect()->route('cars.edit', $car->id)->with('success', 'Car updated successfully.');
    }






        public function deletePhoto(CarPhoto $photo)
        {
            // Delete from storage
            Storage::disk('public')->delete($photo->photo);
            // Delete record
            $photo->delete();

            return response()->json(['success' => true]);
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::with('photos')->findOrFail($id);

        // Delete associated photos from storage
        foreach ($car->photos as $photo) {
            Storage::disk('public')->delete($photo->photo);
        }

        // Delete car (this will also delete photos due to foreign key constraints if set up)
        $car->delete();

        return redirect()->route('cars.index')
                         ->with('success', 'Car deleted successfully.');
    }
}
