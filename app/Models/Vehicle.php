<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_number',
        'vehicle_type',
        'plate_number',
        'driver_name',
        'driver_phone',
        'status',
        'capacity_kg',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
