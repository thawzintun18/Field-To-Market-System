<?php

use App\Http\Controllers\Farmer\BuyerController;
use App\Http\Controllers\Farmer\BuyingStationController;
use App\Http\Controllers\Farmer\CropController;
use App\Http\Controllers\Farmer\CropExpenseController;
use App\Http\Controllers\Farmer\DriverController;
use App\Http\Controllers\Farmer\FarmerAndCropController;
use App\Http\Controllers\Farmer\FarmerController;
use App\Http\Controllers\Farmer\FarmerCropController;
use App\Http\Controllers\Farmer\HarvestController;
use App\Http\Controllers\Farmer\PaymentMethodController;
use App\Http\Controllers\Farmer\ProfileController;
use App\Http\Controllers\Farmer\PurchaseController;
use App\Http\Controllers\Farmer\PurchaseRequestController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'farmer', 'middleware' => 'FarmerMiddleware'], function () {

    Route::get('farmerDashboard', [FarmerController::class, 'farmerDashboard'])->name('farmer#dashboard');

    Route::group(['prefix' => 'field'], function () {
        Route::get('directPage', [FarmerCropController::class, 'directPage'])->name('farmer#directPage');
        Route::post('create', [FarmerCropController::class, 'create'])->name('farmer#create');
        Route::get('list', [FarmerCropController::class, 'list'])->name('farmer#list');
        Route::get('delete/{id}', [FarmerCropController::class, 'delete'])->name('farmer#delete');
        Route::get('edit/{id}', [FarmerCropController::class, 'edit'])->name('farmer#edit');
        Route::post('update/{id}', [FarmerCropController::class, 'update'])->name('farmer#update');
        Route::get('detail/{id}', [FarmerCropController::class, 'detail'])->name('farmer#detail');
    });

    Route::group(['prefix' => 'crop'], function () {
        // Route::get('list', [CropController::class, 'list'])->name('farmer#list');
        Route::get('create', [CropController::class, 'create'])->name('farmer#addCrop');
        Route::post('creation', [CropController::class, 'creation'])->name('farmer#createCrop');
        Route::get('edit/{id}', [CropController::class, 'edit'])->name('farmer#editCrop');
        Route::post('edition', [CropController::class, 'edition'])->name('farmer#editionCrop');
        Route::delete('delete/{id}', [CropController::class, 'deleteCrop'])->name('farmer#deleteCrop');
        // Route::get('farmerDashboard', [FarmerController::class, 'farmerDashboard'])->name('farmer#dashboard');
    });
    Route::group(['prefix' => 'cropExpense'], function () {
        Route::get('create/{id}', [CropExpenseController::class, 'create'])->name('farmer#addCropExpense');
        Route::post('creation', [CropExpenseController::class, 'creation'])->name('farmer#createCropExpense');
        Route::get('edit/{id}', [CropExpenseController::class, 'edit'])->name('farmer#editCropExpense');
        Route::post('update', [CropExpenseController::class, 'update'])->name('farmer#updateCropExpense');
        Route::get('delete/{id}', [CropExpenseController::class, 'delete'])->name('farmer#deleteCropExpense');
        // Route::get('farmerDashboard' , [FarmerController::class , 'farmerDashboard'])->name('farmer#dashboard');
    });

    Route::group(['prefix' => 'farmer-crop'], function () {
        Route::get('directPage', [FarmerAndCropController::class, 'directPage'])->name('farmer-crop#directPage');
        Route::post('create', [FarmerAndCropController::class, 'create'])->name('farmer-crop#create');
        Route::get('list', [FarmerAndCropController::class, 'list'])->name('farmer-crop#list');
        Route::post('select', [FarmerAndCropController::class, 'select'])->name('farmer-crop#select');
        Route::get('delete/{id}', [FarmerAndCropController::class, 'delete'])->name('farmer-crop#delete');
        Route::get('detail/{id}', [FarmerAndCropController::class, 'detail'])->name('farmer-crop#detail');
        Route::get('edit/{id}', [FarmerAndCropController::class, 'edit'])->name('farmer-crop#edit');
        Route::post('update/{id}', [FarmerAndCropController::class, 'update'])->name('farmer-crop#update');
    });

    Route::group(['prefix' => 'payment'], function () {
        Route::get('list', [PaymentMethodController::class, 'list'])->name('farmer#paymentList');
        Route::get('directPage', [PaymentMethodController::class, 'directPage'])->name('farmer#paymentPage');
        Route::post('create', [PaymentMethodController::class, 'create'])->name('farmer#createPayment');
        Route::get('edit/{id}', [PaymentMethodController::class, 'edit'])->name('farmer#editPayment');
        Route::post('update/{id}', [PaymentMethodController::class, 'update'])->name('farmer#updatePayment');
        Route::get('delete/{id}', [PaymentMethodController::class, 'delete'])->name('farmer#deletePayment');
    });

    Route::group(['prefix' => 'harvest'], function () {
        Route::get('directPage/{id}', [HarvestController::class, 'directPage'])->name('harvest#directPage');
        Route::post('create/{id}', [HarvestController::class, 'create'])->name('harvest#create');
        Route::get('list/{id}', [HarvestController::class, 'list'])->name('harvest#list');
        Route::get('delete/{id}', [HarvestController::class, 'delete'])->name('harvest#delete');
        Route::get('edit/{id}', [HarvestController::class, 'edit'])->name('harvest#edit');
        Route::post('update/{id}', [HarvestController::class, 'update'])->name('harvest#update');
    });

    Route::group(['prefix' => 'buying_station'], function () {
        Route::get('directPage', [BuyingStationController::class, 'directPage'])->name('buying_station#directPage');
        Route::post('create', [BuyingStationController::class, 'create'])->name('buying_station#create');
    });

    Route::group(['prefix' => 'purchase_request'], function () {
        Route::get('farmer_list', [PurchaseRequestController::class, 'list'])->name('farmer_purchase_request#list');
        Route::post('select', [PurchaseRequestController::class, 'select'])->name('purchase_request#select');
        Route::get('detail/{id}', [PurchaseRequestController::class, 'detail'])->name('purchase_request#detail');
    });

    Route::group(['prefix' => 'purchase'], function () {
        Route::get('farmer-list', [PurchaseController::class, 'list'])->name('farmer_purchase#list');
        Route::get('farmer-detail/{id}', [PurchaseController::class, 'detail'])->name('farmer-purchase#detail');
        Route::get('broker-payment-transation-view/{id}', [PurchaseController::class, 'viewTransation'])->name('farmer-parchase#viewTransation');
    });

    Route::group(['prefix' => 'buyer'], function () {
        Route::get('directPage', [BuyerController::class, 'directPage'])->name('buyer#directPage');
        Route::post('create', [BuyerController::class, 'create'])->name('buyer#create');
    });

    Route::group(['prefix' => 'farmerProfile'], function () {
        Route::get('detail', [ProfileController::class, 'detail'])->name('farmerProfile#detail');
        Route::get('edit', [ProfileController::class, 'edit'])->name('farmerProfile#edit');
        Route::post('update', [ProfileController::class, 'update'])->name('farmerProfile#update');
        Route::get('passwordDirect', [ProfileController::class, 'passwordDirect'])->name('farmerProfile#passwordDirect');
        Route::post('passwordChange', [ProfileController::class, 'passwordChange'])->name('farmerProfile#passwordChange');
    });

    Route::group(['prefix' => 'driver'], function(){
        Route::get('directPage', [DriverController::class, 'directPage'])->name('driver#directPage');
        Route::post('create', [DriverController::class, 'create'])->name('driver#create');
    });

});
