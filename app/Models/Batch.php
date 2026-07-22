<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = [
        'batch_code',
        'crop_id',
        'grade_id',
        'warehouse_id',
        'unit',
        'total_quantity'
    ];
}
