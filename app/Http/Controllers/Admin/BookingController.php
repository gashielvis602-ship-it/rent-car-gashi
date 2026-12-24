<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return view('admin.bookings.index',['bookings'=>Booking::with(['vehicle','customer'])->latest()->paginate(15)]);
    }
    public function show(Booking $booking)
    {
        return view('admin.bookings.show',['booking'=>$booking->load(['vehicle','customer'])]);
    }
    public function edit(Booking $booking) { return $this->show($booking); }
    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate(['status'=>'required|in:pending,confirmed,active,completed,cancelled']);
        $booking->update($data);
        if ($data['status'] === 'active') $booking->vehicle->update(['is_available'=>false]);
        if (in_array($data['status'], ['completed','cancelled'])) $booking->vehicle->update(['is_available'=>true]);
        return back()->with('success','Statusi i rezervimit u përditësua.');
    }
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success','Rezervimi u fshi.');
    }
}
