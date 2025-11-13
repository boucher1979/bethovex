<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Resources\LocationResource;
use Clickbar\Magellan\Data\Geometries\Point;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Use the resource collection to format all locations
        return LocationResource::collection(Location::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        error_log($request->getContent());
        $validatedData = $request->validate([
            'id' => 'required|string|unique:locations,id',
            'title' => 'required|string|max:255',
            'position.lat' => 'required|numeric|between:-90,90',
            'position.lng' => 'required|numeric|between:-180,180',
        ]);

        $location = Location::create([
            'id' => $validatedData['id'], 
            'name' => $validatedData['title'],
            'address' => '',
            'location' => Point::make(
                $validatedData['position']['lng'],
                $validatedData['position']['lat']
            ),
        ]);

        return new LocationResource($location);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        $location->delete();
        return response()->noContent();
    }
}
