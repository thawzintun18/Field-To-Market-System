<?php

use App\Http\Controllers\Broker\BrokerController;
use App\Http\Controllers\Broker\PurchaseController;
use App\Http\Controllers\Broker\PurchaseRequestController;
use Illuminate\Support\Facades\Route;



Route::group(['prefix' => 'broker' , 'middleware' => 'BrokerMiddleware'] , function(){

    Route::get('brokerDashboard' , [BrokerController::class , 'brokerDashboard'])->name('broker#brokerDashboard');

    Route::group(['prefix' => 'purchase_request'] , function(){
        Route::get('farmer_crop_list' , [PurchaseRequestController::class , 'farmer_crop_list'])->name('purchase_request#farmer_crop_list');
        Route::get('farmer_crop_detail/{id}' , [PurchaseRequestController::class , 'farmer_crop_detail'])->name('purchase_request#farmer_crop_detail');
        Route::get('directPage/{id}' , [PurchaseRequestController::class , 'directPage'])->name('purchase_request#directPage');
        Route::post('create' , [PurchaseRequestController::class , 'create'])->name('purchase_request#create');
        Route::get('list' , [PurchaseRequestController::class , 'list'])->name('purchase_request#list');
        Route::get('delete/{id}' , [PurchaseRequestController::class , 'delete'])->name('purchase_request#delete');
        Route::get('edit/{id}' , [PurchaseRequestController::class , 'edit'])->name('purchase_request#edit');
        Route::post('update/{id}' , [PurchaseRequestController::class , 'update'])->name('purchase_request#update');
    });

    Route::group(['prefix' => 'purchase'] , function(){
        Route::get('directPage/{id}' , [PurchaseController::class , 'directPage'])->name('purchase#directPage');
        Route::post('create' , [PurchaseController::class , 'create'])->name('purchase#create');
        Route::get('list' , [PurchaseController::class , 'list'])->name('purchase#list');
        Route::get('delete/{id}' , [PurchaseController::class , 'delete'])->name('purchase#delete');
        Route::get('detail/{id}' , [PurchaseController::class , 'detail'])->name('purchase#detail');
    });

});
