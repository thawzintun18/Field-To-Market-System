<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasePayment extends Model
{
    protected $fillable = [
        'purchase_id',
        'total_amount',
        'paid_amount',
        'payment_method_id',
        'status'
    ];
}
