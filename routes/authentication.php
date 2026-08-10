<?php

use App\Http\Controllers\Authentication\AuthController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'authentication'], function () {

    Route::get('driectPage', [AuthController::class, 'driectPage'])->name('authentication#driectPage');

    Route::get('farmerdelete/{userId}/{roleId}', [AuthController::class, 'farmerdelete'])->name('authentication#farmerdelete');

    Route::get('brokerdelete/{userId}/{roleId}', [AuthController::class, 'brokerdelete'])->name('authentication#brokerdelete');

    Route::get('buyerdelete/{userId}/{roleId}', [AuthController::class, 'buyerdelete'])->name('authentication#buyerdelete');

    Route::get('driverdelete/{userId}/{roleId}', [AuthController::class, 'driverdelete'])->name('authentication#driverdelete');

    Route::get('/switch-role/farmer', function () {

        session([
            'active_role' => 'Farmer',
        ]);

        return redirect()->route('farmer#dashboard');

    })->name('switch.farmer');

    Route::get('/switch-role/broker', function () {

        session([
            'active_role' => 'ProcurementStaff',
        ]);

        return redirect()->route('broker#brokerDashboard');

    })->name('switch.broker');

    Route::get('/switch-role/buyer', function () {

        session([
            'active_role' => 'Buyer',
        ]);

        return redirect()->route('buyer#dashboard');

    })->name('switch.buyer');

    Route::get('/switch-role/driver', function () {

        session([
            'active_role' => 'Driver',
        ]);

        return redirect()->route('driver#dashboard');

    })->name('switch.driver');
    Route::get('/switch-role/admin', function () {

        session([
            'active_role' => 'Admin',
        ]);

        return redirect()->route('admin#adminDashboard');

    })->name('switch.admin');
});
