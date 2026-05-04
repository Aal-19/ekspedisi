<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ShipmentTracking;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
    'order_id',
    'shipment_number',
    'origin_city',
    'destination_city',
    'status',   
    'total_weight',
    'shipping_cost',
    'shipment_date'
];

    protected $casts = [
        'shipment_date' => 'datetime',
        'estimated_delivery' => 'datetime',
        'actual_delivery' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackings()
    {
        return $this->hasMany(ShipmentTracking::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
