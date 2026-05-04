<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_number',
        'order_date',
        'origin_city',
        'destination_city',
        'recipient_name',
        'recipient_address',
        'recipient_phone',
        'items_description',
        'status',
        'payment_status',
        'total_amount',
        'notes',
        'total_weight',
    ];

    protected $casts = [
        'order_date' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }
}