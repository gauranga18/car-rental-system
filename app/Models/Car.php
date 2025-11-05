<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'image',
        'price_per_day',
        'fuel_type',
        'transmission',
        'seats',
        'year',
        'is_available',
        'description',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price_per_day' => 'decimal:2',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
