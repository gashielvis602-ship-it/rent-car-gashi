<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'vehicles' => Vehicle::count(),
            'available' => Vehicle::where('is_available', true)->count(),
            'bookings' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'customers' => Customer::count(),
            'revenue' => Booking::where('status', '!=', 'cancelled')->sum('total_price'),
        ];
        $recentBookings = Booking::with(['vehicle', 'customer'])->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
