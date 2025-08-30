<?php

use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Vehicle routes - Web interface
Route::middleware(['auth'])->group(function () {
    Route::resource('vehicles', VehicleController::class);
    Route::get('/map', function () {
        return view('vehicles.map');
    })->name('vehicles.map');
});

// Admin-only routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/vehicles/{vehicle}/update-location', [VehicleController::class, 'updateLocation'])
        ->name('vehicles.update-location');
});

require __DIR__.'/auth.php';
