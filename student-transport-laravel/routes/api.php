<?php

use App\Http\Controllers\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['auth:sanctum'])->group(function () {
    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Vehicle API routes
    Route::apiResource('vehicles', VehicleController::class);
    
    // Special routes for vehicle management
    Route::get('/vehicles-map-data', [VehicleController::class, 'mapData'])
        ->name('api.vehicles.map-data');
    
    Route::post('/vehicles/{vehicle}/location', [VehicleController::class, 'updateLocation'])
        ->middleware('admin')
        ->name('api.vehicles.update-location');
});

// Public API routes (for external clients)
Route::get('/vehicles-public', [VehicleController::class, 'index'])
    ->name('api.vehicles.public');
