<?php

use App\Http\Controllers\Driver\DriverController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'driver', 'middleware' => 'DriverMiddleware'], function(){
    Route::get('driverDashboard', [DriverController::class, 'driverDashboard'])->name('driver#dashboard');

    Route::group(['prefix' => 'driver'], function(){
        // Route::get('driver', [DriverController::class, 'home'])->name('driver#home');
    });
});
