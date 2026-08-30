<?php

use App\Http\Controllers\Driver\DriverController;
use App\Http\Controllers\Driver\DriverDeliveryController;
use App\Http\Controllers\Driver\DriverPaymentController;
use App\Http\Controllers\Driver\DriverShipmentController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'driver', 'middleware' => 'DriverMiddleware'], function(){

    Route::patch('/online', [DriverController::class, 'goOnline'])->name('driver#online');    // Online
    Route::patch('/offline', [DriverController::class, 'goOffline'])->name('driver#offline');    // Offline
    Route::get('profile', [DriverController::class, 'profile'])->name('driver#profile');

     // Driver Profile Edit Page
    Route::get('/profileEdit/edit', [DriverController::class, 'editProfile'])->name('driver#editProfile');
    // Update Driver Profile
    Route::put('/profile', [DriverController::class, 'updateProfile'])->name('driver#updateProfile');


    Route::get('passwordDirect', [DriverController::class, 'passwordDirect'])->name('driver#passwordDirect');
    Route::post('passwordChange', [DriverController::class, 'passwordChange'])->name('driver#passwordChange');


    Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('driver#dashboard');    // Dashboard

    Route::group(['prefix' => 'shipment'], function(){
        Route::get('list', [DriverShipmentController::class, 'index'])->name('driver#shipment#list');// Shipment List
        Route::get('detail/{id}', [DriverShipmentController::class, 'show'])->name('driver#shipment#detail');// Shipment Detail
        Route::patch('{id}/status', [DriverShipmentController::class, 'updateStatus'])->name('driver#shipment#status');// Update Shipment Status
        Route::patch('{id}/reject', [DriverShipmentController::class, 'rejectShipment'])->name('driver#shipment#reject');// reject Shipment Status

        Route::get('delivery-history', [DriverDeliveryController::class, 'history'])->name('driver#deliveryHistory');
    });

    Route::group(['prefix' => 'payment-methods'], function(){
        Route::get('list', [DriverPaymentController::class, 'list'])->name('driver#paymentMethodList');
        Route::get('create', [DriverPaymentController::class, 'create'])->name('driver#paymentMethodCreate');
        Route::post('store', [DriverPaymentController::class, 'store'])->name('driver#paymentMethodStore');
        Route::get('edit/{id}', [DriverPaymentController::class, 'edit'])->name('driver#paymentMethodEdit');
        Route::post('update', [DriverPaymentController::class, 'update'])->name('driver#paymentMethodUpdate');
        Route::delete('delete/{id}', [DriverPaymentController::class, 'delete'])->name('driver#paymentMethodDelete');
    });
});
