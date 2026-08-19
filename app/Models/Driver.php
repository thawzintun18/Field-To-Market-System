<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gender',
        'date_of_birth',
        'phone',
        'nrc',
        'address',
        'township',
        'state_region',
        'latitude',
        'longitude',
        'license_number',
        'license_expiry',
        'experience_year',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_model',
        'vehicle_number',
        'load_capacity',
        'vehicle_image',
        'status',
        'fuel_type',
        'fuel_consumption'

        // 'current_latitude',
        // 'current_longitude',

        // 'availability',
        // 'is_verified',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relationship
    |--------------------------------------------------------------------------
    */

    // Driver belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    // Full vehicle name
    public function getVehicleInfoAttribute()
    {
        return $this->vehicle_brand . ' ' . $this->vehicle_model;
    }


    // Check driver available
    public function getIsAvailableAttribute()
    {
        return $this->availability == 'Available';
    }
}
