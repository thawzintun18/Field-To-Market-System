<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'buyer_order_id',
        'invoice_no',
        'unit_price',
        'total_amount',
        'status',
        'issued_at'
    ];
}
