<?php

namespace App\Http\Controllers;

use App\Models\CarPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarPhotoController extends Controller
{
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CarPhoto  $photo
     * @return \Illuminate\Http\Response
     */
    public function destroy(CarPhoto $photo)
    {
        // 1. Delete the photo file from storage
        if (Storage::disk('public')->exists($photo->photo)) {
            Storage::disk('public')->delete($photo->photo);
        }

        // 2. Delete the photo record from the database
        $photo->delete();

        // 3. Redirect back with a success message
        return back()->with('success', 'Photo deleted successfully.');
    }
}