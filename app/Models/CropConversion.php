<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CropConversion extends Model
{
    protected $fillable = [
        'crop_id',
        'kg_per_tin'
    ];
}
