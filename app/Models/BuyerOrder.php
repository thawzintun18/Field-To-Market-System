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
        'delivery_city',
        'delivery_location',
        'needed_by_date',
        'status',
    ];
}
