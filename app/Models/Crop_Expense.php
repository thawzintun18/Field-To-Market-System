<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop_Expense extends Model
{
    protected $table = 'crop_expenses';
    protected $fillable = [
        'farmer_crop_id',
        'expense_type',
        'description',
        'amount',
        'expense_date',
        'receipt_image',
    ];
}
