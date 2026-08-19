<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderShipment extends Model
{
    protected $fillable = [

        'buyer_order_id',

        'shipment_id',

        'quantity_allocated',

        'status',

    ];
}
