<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        return view('admin.vehicles.index', ['vehicles' => Vehicle::latest()->paginate(12)]);
    }
    public function create() { return view('admin.vehicles.form', ['vehicle' => new Vehicle()]); }
    public function store(Request $request)
    {
        $data = $request->validate([
            'brand'=>'required|string|max:80','model'=>'required|string|max:80','year'=>'required|integer|min:1990|max:2030',
            'category'=>'required|string','transmission'=>'required|string','fuel'=>'required|string','seats'=>'required|integer|min:1|max:12',
            'price_per_day'=>'required|numeric|min:1','plate_number'=>'required|string|max:30|unique:vehicles,plate_number',
            'description'=>'nullable|string|max:2000','image_file'=>'nullable|image|max:2048',
        ]);
        $data['is_available'] = $request->boolean('is_available');
        if ($request->hasFile('image_file')) $data['image'] = $request->file('image_file')->store('vehicles','public');
        unset($data['image_file']);
        Vehicle::create($data);
        return redirect()->route('admin.vehicles.index')->with('success','Automjeti u shtua.');
    }
    public function show(Vehicle $vehicle) { return view('admin.vehicles.show', compact('vehicle')); }
    public function edit(Vehicle $vehicle) { return view('admin.vehicles.form', compact('vehicle')); }
    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand'=>'required|string|max:80','model'=>'required|string|max:80','year'=>'required|integer|min:1990|max:2030',
            'category'=>'required|string','transmission'=>'required|string','fuel'=>'required|string','seats'=>'required|integer|min:1|max:12',
            'price_per_day'=>'required|numeric|min:1','plate_number'=>'required|string|max:30|unique:vehicles,plate_number,'.$vehicle->id,
            'description'=>'nullable|string|max:2000','image_file'=>'nullable|image|max:2048',
        ]);
        $data['is_available'] = $request->boolean('is_available');
        if ($request->hasFile('image_file')) {
            if ($vehicle->image) Storage::disk('public')->delete($vehicle->image);
            $data['image'] = $request->file('image_file')->store('vehicles','public');
        }
        unset($data['image_file']);
        $vehicle->update($data);
        return redirect()->route('admin.vehicles.index')->with('success','Automjeti u përditësua.');
    }
    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->image) Storage::disk('public')->delete($vehicle->image);
        $vehicle->delete();
        return back()->with('success','Automjeti u fshi.');
    }
}
