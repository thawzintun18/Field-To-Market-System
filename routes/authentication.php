<?php

use App\Http\Controllers\Authentication\AuthController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'authentication'], function () {

    Route::get('driectPage', [AuthController::class, 'driectPage'])->name('authentication#driectPage');

    Route::get('delete/{userId}/{roleId}', [AuthController::class, 'delete'])->name('authentication#delete');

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

});
