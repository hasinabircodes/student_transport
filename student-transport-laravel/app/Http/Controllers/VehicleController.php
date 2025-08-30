<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    /**
     * Display a listing of vehicles.
     */
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $vehicles = Vehicle::all();
            return response()->json([
                'success' => true,
                'data' => $vehicles,
                'message' => 'Vehicles retrieved successfully'
            ]);
        }

        $vehicles = Vehicle::paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $this->authorize('create', Vehicle::class);
        return view('vehicles.create');
    }

    /**
     * Store a newly created vehicle.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Vehicle::class);

        $validated = $request->validate([
            'van_no' => ['required', 'string', 'max:20', 'unique:vehicles,van_no'],
            'route' => ['required', 'string', 'max:100'],
            'driver_name' => ['required', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $vehicle = Vehicle::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $vehicle,
                'message' => 'Vehicle created successfully'
            ], 201);
        }

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle created successfully');
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Request $request, Vehicle $vehicle)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $vehicle,
                'message' => 'Vehicle retrieved successfully'
            ]);
        }

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified vehicle.
     */
    public function update(Request $request, Vehicle $vehicle): JsonResponse
    {
        $this->authorize('update', $vehicle);

        $validated = $request->validate([
            'van_no' => ['required', 'string', 'max:20', Rule::unique('vehicles', 'van_no')->ignore($vehicle->id)],
            'route' => ['required', 'string', 'max:100'],
            'driver_name' => ['required', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $vehicle->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $vehicle->fresh(),
                'message' => 'Vehicle updated successfully'
            ]);
        }

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle updated successfully');
    }

    /**
     * Remove the specified vehicle.
     */
    public function destroy(Request $request, Vehicle $vehicle): JsonResponse
    {
        $this->authorize('delete', $vehicle);

        $vehicle->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle deleted successfully'
            ]);
        }

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully');
    }

    /**
     * Update vehicle location (GPS coordinates).
     */
    public function updateLocation(Request $request, Vehicle $vehicle): JsonResponse
    {
        $this->authorize('update', $vehicle);

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $vehicle->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $vehicle->fresh(),
            'message' => 'Vehicle location updated successfully'
        ]);
    }

    /**
     * Get vehicles with location data for map display.
     */
    public function mapData(): JsonResponse
    {
        $vehicles = Vehicle::withLocation()->get(['id', 'van_no', 'route', 'driver_name', 'latitude', 'longitude']);

        return response()->json([
            'success' => true,
            'data' => $vehicles,
            'message' => 'Vehicle map data retrieved successfully'
        ]);
    }
}
