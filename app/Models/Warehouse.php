<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'buying_station_id',
        'name',
        'location',
        'city',
        'capacity',
        'latitude',
        'longitude'
    ];
}
