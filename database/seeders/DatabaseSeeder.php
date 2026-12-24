<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Gashi',
            'email' => 'admin@gashi.rent',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $vehicles = [
            ['brand'=>'BMW','model'=>'Seria 5','year'=>2024,'category'=>'Luksoz','transmission'=>'Automatik','fuel'=>'Benzinë','seats'=>5,'price_per_day'=>89,'plate_number'=>'01-123-AA','image'=>'vehicles/bmw-seria-5.jpg','description'=>'Elegancë dhe komoditet për udhëtime biznesi ose pushimi.','is_available'=>true],
            ['brand'=>'Mercedes-Benz','model'=>'GLE','year'=>2023,'category'=>'SUV','transmission'=>'Automatik','fuel'=>'Dizel','seats'=>5,'price_per_day'=>125,'plate_number'=>'01-124-AA','image'=>'vehicles/mercedes-gle.jpg','description'=>'SUV premium me hapësirë të madhe dhe teknologji moderne.','is_available'=>true],
            ['brand'=>'Audi','model'=>'A6','year'=>2024,'category'=>'Luksoz','transmission'=>'Automatik','fuel'=>'Dizel','seats'=>5,'price_per_day'=>95,'plate_number'=>'01-125-AA','image'=>'vehicles/audi-a6.jpg','description'=>'Performancë e qetë dhe dizajn premium.','is_available'=>true],
            ['brand'=>'Volkswagen','model'=>'Golf 8','year'=>2023,'category'=>'Ekonomik','transmission'=>'Automatik','fuel'=>'Benzinë','seats'=>5,'price_per_day'=>45,'plate_number'=>'01-126-AA','image'=>'vehicles/volkswagen-golf-8.jpg','description'=>'Zgjidhje ekonomike dhe praktike për qytet.','is_available'=>true],
            ['brand'=>'Toyota','model'=>'RAV4','year'=>2022,'category'=>'SUV','transmission'=>'Automatik','fuel'=>'Hibrid','seats'=>5,'price_per_day'=>72,'plate_number'=>'01-127-AA','image'=>'vehicles/toyota-rav4.jpg','description'=>'Hibrid i besueshëm për çdo destinacion.','is_available'=>true],
            ['brand'=>'Škoda','model'=>'Superb','year'=>2023,'category'=>'Business','transmission'=>'Automatik','fuel'=>'Dizel','seats'=>5,'price_per_day'=>68,'plate_number'=>'01-128-AA','image'=>'vehicles/skoda-superb.jpg','description'=>'Komoditet dhe bagazh të bollshëm.','is_available'=>true],
        ];
        foreach ($vehicles as $vehicle) Vehicle::create($vehicle);
    }
}
