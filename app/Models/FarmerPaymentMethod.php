<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerPaymentMethod extends Model
{
    protected $fillable = [
        'user_id',
        'farmer_id',
        'user_id',
        'method_type',
        'account_name',
        'account_number',
        'status',
    ];
}
