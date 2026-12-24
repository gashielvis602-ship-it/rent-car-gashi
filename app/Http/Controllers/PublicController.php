<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;

class PublicController extends Controller
{
    public function home()
    {
        $featured = Vehicle::where('is_available', true)->latest()->take(6)->get();
        return view('public.home', compact('featured'));
    }

    public function vehicles(Request $request)
    {
        $query = Vehicle::where('is_available', true);
        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")->orWhere('model', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('transmission')) $query->where('transmission', $request->transmission);
        if ($request->filled('max_price')) $query->where('price_per_day', '<=', $request->max_price);
        $vehicles = $query->paginate(9)->withQueryString();
        $categories = Vehicle::distinct()->pluck('category');
        return view('public.vehicles', compact('vehicles', 'categories'));
    }

    public function show(Vehicle $vehicle)
    {
        return view('public.vehicle', compact('vehicle'));
    }

    public function about() { return view('public.about'); }
    public function contact() { return view('public.contact'); }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);
        return back()->with('success', 'Mesazhi u dërgua me sukses! Do t’ju përgjigjemi së shpejti.');
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $conflict = Booking::where('vehicle_id', $vehicle->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']]);
            })->exists();
        if ($conflict) return back()->withInput()->withErrors(['dates' => 'Automjeti nuk është i lirë për datat e zgjedhura.']);

        $customer = Customer::firstOrCreate(
            ['email' => $validated['email']],
            ['first_name' => $validated['first_name'], 'last_name' => $validated['last_name'], 'phone' => $validated['phone'], 'user_id' => Auth::id()]
        );
        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        Booking::create([
            'vehicle_id' => $vehicle->id,
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_price' => $days * $vehicle->price_per_day,
            'notes' => $validated['notes'] ?? null,
        ]);
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Rezervimi u pranua! Do të kontaktoheni për konfirmim.');
    }

    public function loginForm() { return view('auth.login'); }
    public function registerForm() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'role' => 'customer']);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(Auth::user()->role === 'admin' ? route('admin.dashboard') : route('home'));
        }
        return back()->withErrors(['email' => 'Kredencialet nuk janë të sakta.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
