<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasePayment extends Model
{
    protected $fillable = [
    'purchase_id',
    'paid_amount',
    'farmer_payment_method_id',

    'sender_name',
    'sender_account_number',
    
    'payment_image',
    'payment_date',
    'status',
];
}
