<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrokerPayment extends Model
{
    protected $fillable = [
        'invoice_id',
        'broker_payment_method_id',
        'amount',
        'receipt_image',
        'paid_at'
    ];
}
