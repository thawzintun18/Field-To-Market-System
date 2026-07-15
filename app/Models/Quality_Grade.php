<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quality_Grade extends Model
{
    protected $fillable = [
        'crop_id',
        'grade_name',
        'max_moisture',
        'max_impurity',
    ];
}
