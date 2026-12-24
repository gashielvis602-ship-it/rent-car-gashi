<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RentCarApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_vehicle_api_are_available(): void
    {
        Vehicle::create([
            'brand' => 'BMW',
            'model' => 'Seria 5',
            'year' => 2024,
            'category' => 'Luksoz',
            'transmission' => 'Automatik',
            'fuel' => 'Benzinë',
            'seats' => 5,
            'price_per_day' => 89,
            'plate_number' => 'TEST-001',
            'is_available' => true,
        ]);

        $this->get('/')->assertOk();
        $this->get('/vehicles')->assertOk();
        $this->get('/vehicles/1')->assertOk();
        $this->get('/api/vehicles')->assertOk()->assertJson(['success' => true]);
    }

    public function test_vehicle_booking_validation_and_creation(): void
    {
        $vehicle = Vehicle::create([
            'brand' => 'Audi',
            'model' => 'A6',
            'year' => 2024,
            'category' => 'Luksoz',
            'transmission' => 'Automatik',
            'fuel' => 'Dizel',
            'seats' => 5,
            'price_per_day' => 95,
            'plate_number' => 'TEST-002',
            'is_available' => true,
        ]);

        $this->post('/bookings', [
            'vehicle_id' => $vehicle->id,
            'first_name' => 'Test',
            'last_name' => 'Klienti',
            'email' => 'test@example.com',
            'phone' => '044123456',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('customers', ['email' => 'test@example.com']);
        $this->assertDatabaseHas('bookings', [
            'vehicle_id' => $vehicle->id,
            'total_price' => '285.00',
        ]);
    }

    public function test_admin_login_and_dashboard_authorization(): void
    {
        $admin = User::create([
            'name' => 'Admin Gashi',
            'email' => 'admin@gashi.rent',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/vehicles')->assertOk();
        $this->actingAs($admin)->get('/admin/bookings')->assertOk();
    }

    public function test_customer_cannot_open_admin_panel(): void
    {
        $customer = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }
}
