<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarPhotoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('cars',CarController::class);

Route::delete('/cars/photo/{photo}', [App\Http\Controllers\CarController::class, 'deletePhoto'])->name('cars.photo.delete');




Route::delete('/car-photos/{photo}', [CarPhotoController::class, 'destroy'])
     ->name('car-photos.destroy');
