<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    protected $table = 'shipment_items';

    protected $fillable = [
        'shipment_id',
        'batch_id',
        'warehouse_id',
        'quantity',
        'unit',
    ];


    // Shipment
    public function shipment()
    {
        return $this->belongsTo(
            Shipment::class,
            'shipment_id'
        );
    }


    // Batch
    public function batch()
    {
        return $this->belongsTo(
            Batch::class,
            'batch_id'
        );
    }
}
