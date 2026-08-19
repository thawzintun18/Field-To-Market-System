<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuyerOrder extends Model
{
    protected $fillable = [
        'buyer_id',
        'broker_id',
        'crop_id',
        'quantity_required',
        'unit',
        'expected_price_range',
        'quality_requirement',
        // 'delivery_location',
        'address',
        'township',
        'state_region',
        'latitude',
        'longitude',
        'needed_by_date',
        'status',
    ];
}
