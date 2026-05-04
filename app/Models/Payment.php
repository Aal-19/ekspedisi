<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'amount',
        'payment_method',
        'payment_status',
        'payment_date',
        'payment_reference',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
