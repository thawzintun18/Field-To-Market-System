<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrokerPaymentMethod extends Model
{
    protected $fillable = [
        'broker_id',
        'method_type',
        'account_name',
        'account_number',
        'status',
    ];
}
