<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentPayment extends Model
{
    use HasFactory;

    protected $table = 'shipment_payments';

    protected $fillable = [
        'shipment_id',
        'amount',
        'payment_method',
        'account_name',
        'account_number',
        'image',
    ];


    /*
    |--------------------------------------------------------------------------
    | Shipment
    |--------------------------------------------------------------------------
    */

    public function shipment()
    {
        return $this->belongsTo(
            Shipment::class,
            'shipment_id'
        );
    }
}
