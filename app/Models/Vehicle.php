<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'code',
        'name',
        'plate_number',
        'type',
        'ownership',
        'region',
        'status',
        'fuel_consumption',
        'service_schedule',
    ];

    public function bookings()
    {
        return $this->hasMany(VehicleBooking::class);
    }
}