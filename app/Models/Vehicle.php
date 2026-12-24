<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand', 'model', 'year', 'category', 'transmission', 'fuel', 'seats',
        'price_per_day', 'plate_number', 'image', 'description', 'is_available',
    ];

    protected function casts(): array
    {
        return ['is_available' => 'boolean', 'price_per_day' => 'decimal:2'];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
