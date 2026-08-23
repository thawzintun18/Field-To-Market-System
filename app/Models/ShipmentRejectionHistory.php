<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentRejectionHistory extends Model
{
    protected $fillable = [
        'shipment_id',
        'driver_id',
        'reason',
    ];
}
