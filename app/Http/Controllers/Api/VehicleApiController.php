<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();
        if ($request->filled('category')) $query->where('category',$request->category);
        if ($request->filled('available')) $query->where('is_available',$request->boolean('available'));
        return response()->json(['success'=>true,'data'=>$query->latest()->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'brand'=>'required|string','model'=>'required|string','year'=>'required|integer','category'=>'required|string',
            'transmission'=>'required|string','fuel'=>'required|string','seats'=>'required|integer','price_per_day'=>'required|numeric',
            'plate_number'=>'required|unique:vehicles,plate_number','description'=>'nullable|string','is_available'=>'boolean',
        ]);
        $vehicle = Vehicle::create($data);
        return response()->json(['success'=>true,'data'=>$vehicle],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        return response()->json(['success'=>true,'data'=>$vehicle]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand'=>'sometimes|string','model'=>'sometimes|string','year'=>'sometimes|integer','category'=>'sometimes|string',
            'transmission'=>'sometimes|string','fuel'=>'sometimes|string','seats'=>'sometimes|integer','price_per_day'=>'sometimes|numeric',
            'plate_number'=>'sometimes|unique:vehicles,plate_number,'.$vehicle->id,'description'=>'nullable|string','is_available'=>'sometimes|boolean',
        ]);
        $vehicle->update($data);
        return response()->json(['success'=>true,'data'=>$vehicle]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return response()->json(['success'=>true,'message'=>'Automjeti u fshi']);
    }
}
