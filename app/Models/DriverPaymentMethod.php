<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPaymentMethod extends Model
{
    protected $fillable = [
        'driver_id',
        'method_type',
        'account_name',
        'account_number',
        'status',
    ];
}
