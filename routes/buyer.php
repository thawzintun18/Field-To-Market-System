<?php

use App\Http\Controllers\Buyer\BrokerPaymentController;
use App\Http\Controllers\Buyer\BuyerController;
use App\Http\Controllers\Buyer\BuyerOrderController;
use App\Http\Controllers\Buyer\BuyerShipmentController;
use App\Http\Controllers\Buyer\ProfileController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'buyer', 'middleware' => 'BuyerMiddleware'], function () {

    Route::get('buyerDashboard', [BuyerController::class, 'buyerDashboard'])->name('buyer#dashboard');

    Route::group(['prefix' => 'buyer-order'], function () {
        Route::get('brokerList', [BuyerOrderController::class, 'brokerList'])->name('buyer-order#brokerList');
        Route::get('warehouseList/{id}', [BuyerOrderController::class, 'warehouseList'])->name('buyer-order#warehouseList');
        Route::get('batchList/{id}', [BuyerOrderController::class, 'batchList'])->name('buyer-order#batchList');
        Route::get('directPage/{broker_id}/{batch_id}', [BuyerOrderController::class, 'directPage'])->name('buyer-order#directPage');
        Route::post('create', [BuyerOrderController::class, 'create'])->name('buyer-order#create');
        Route::get('list', [BuyerOrderController::class, 'list'])->name('buyer-order#list');
        Route::get('delete/{id}', [BuyerOrderController::class, 'delete'])->name('buyer-order#delete');
        Route::get('detail/{id}', [BuyerOrderController::class, 'detail'])->name('buyer-order#detail');
        Route::get('edit/{buyer_order_id}/{broker_id}', [BuyerOrderController::class, 'edit'])->name('buyer-order#edit');
        Route::post('update/{id}', [BuyerOrderController::class, 'update'])->name('buyer-order#update');
    });

    Route::group(['prefix' => 'brokerPayment'], function () {
        Route::get('directPage/{borker_id}/{buyer_order_id}', [BrokerPaymentController::class, 'directPage'])->name('brokerPayment#directPage');
        Route::post('create', [BrokerPaymentController::class, 'create'])->name('brokerPayment#create');
        Route::get('accountName', [BrokerPaymentController::class, 'accountName'])->name('brokerPayment#accountName');
        Route::get('accountNumber', [BrokerPaymentController::class, 'accountNumber'])->name('brokerPayment#accountNumber');
        Route::get('paymentlist', [BrokerPaymentController::class, 'paymentlist'])->name('brokerPayment#paymentlist');
    });

    Route::group(['prefix' => 'shipment'], function () {
        // Route::get('list', [BuyerShipmentController::class, 'shipmentList'])->name('buyer#shipment#list');

        Route::get('list', [BuyerShipmentController::class, 'shipmentList'])->name('shipments.list');
        Route::get('{id}/detail', [BuyerShipmentController::class, 'shipmentDetail'])->name('shipments.detail');
        Route::post('{id}/confirm-delivery', [BuyerShipmentController::class, 'confirmDelivery'])->name('shipments.confirmDelivery');
    });

    Route::group(['prefix' => 'BuyerProfile'], function () {
        Route::get('detail', [ProfileController::class, 'detail'])->name('BuyerProfile#detail');
        Route::get('edit', [ProfileController::class, 'edit'])->name('BuyerProfile#edit');
        Route::post('update', [ProfileController::class, 'update'])->name('BuyerProfile#update');
        Route::get('passwordDirect', [ProfileController::class, 'passwordDirect'])->name('BuyerProfile#passwordDirect');
        Route::post('passwordChange', [ProfileController::class, 'passwordChange'])->name('BuyerProfile#passwordChange');
        Route::get('buyerDetail', [ProfileController::class, 'buyerDetail'])->name('BuyerProfile#buyerDetail');
        Route::get('buyerEdit', [ProfileController::class, 'buyerEdit'])->name('BuyerProfile#buyerEdit');
        Route::post('buyerUpdate', [ProfileController::class, 'buyerUpdate'])->name('BuyerProfile#buyerUpdate');
    });
});
