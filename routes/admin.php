<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FarmerController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'admin' , 'middleware' => 'AdminMiddleware'] , function(){

    Route::get('adminDashboard' , [AdminController::class , 'adminDashboard'])->name('admin#adminDashboard');

    Route::group(['prefix' => 'farmer'] , function(){
        Route::get('accountList' , [FarmerController::class , 'accountList'])->name('farmer#accountList');
        Route::get('farmList/{id}' , [FarmerController::class , 'farmList'])->name('farmer#farmList');
        Route::get('farmerCropList/{farmer_id}/{user_id}' , [FarmerController::class , 'farmerCropList'])->name('farmer#farmerCropList');
        Route::get('harvestList/{farmer_id}/{user_id}' , [FarmerController::class , 'harvestList'])->name('farmer#harvestList');
        Route::get('cropExpenseList/{farmer_id}/{user_id}' , [FarmerController::class , 'cropExpenseList'])->name('farmer#cropExpenseList');
        Route::get('purchaseRequestList/{farmer_id}/{user_id}' , [FarmerController::class , 'purchaseRequestList'])->name('farmer#purchaseRequestList');
        Route::get('purchaseList/{farmer_id}/{purchase_request_id}/{user_id}' , [FarmerController::class , 'purchaseList'])->name('farmer#purchaseList');
        Route::get('paymentMethod/{user_id}' , [FarmerController::class , 'paymentMethod'])->name('farmer#paymentMethod');
        Route::post('select' , [FarmerController::class , 'select'])->name('farmer#select');
        Route::get('farmerDetail/{user_id}' , [FarmerController::class , 'farmerDetail'])->name('farmer#farmerDetail');
    });

});
