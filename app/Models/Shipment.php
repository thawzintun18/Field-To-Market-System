<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shipments';

    protected $fillable = [
        'driver_id',
        'buyer_order_id',
        'quantity_shipped',
        'distance_km',
        'from_location',
        'to_location',
        'delivery_fee',
        'status',
        'rejection_reason',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'quantity_shipped' => 'decimal:3',
        'distance_km' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];


    // Shipment belongs to Driver
    public function driver()
    {
        return $this->belongsTo(
            Driver::class,
            'driver_id'
        );
    }


    // Shipment belongs to Buyer Order
    public function buyerOrder()
    {
        return $this->belongsTo(
            BuyerOrder::class,
            'buyer_order_id'
        );
    }


    // Shipment has many Shipment Items
    public function items()
    {
        return $this->hasMany(
            ShipmentItem::class,
            'shipment_id'
        );
    }
}
