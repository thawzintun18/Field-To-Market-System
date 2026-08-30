<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDriverController;
use App\Http\Controllers\Admin\BrokerController;
use App\Http\Controllers\Admin\BuyerController;
use App\Http\Controllers\Admin\FarmerController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'middleware' => 'AdminMiddleware'], function () {

    Route::get('adminDashboard', [AdminController::class, 'adminDashboard'])->name('admin#adminDashboard');

    Route::group(['prefix' => 'farmer'], function () {
        Route::get('accountList', [FarmerController::class, 'accountList'])->name('farmer#accountList');
        Route::get('farmList/{id}', [FarmerController::class, 'farmList'])->name('farmer#farmList');
        Route::get('farmerCropList/{farmer_id}/{user_id}', [FarmerController::class, 'farmerCropList'])->name('farmer#farmerCropList');
        Route::get('harvestList/{farmer_id}/{user_id}', [FarmerController::class, 'harvestList'])->name('farmer#harvestList');
        Route::get('cropExpenseList/{farmer_id}/{user_id}', [FarmerController::class, 'cropExpenseList'])->name('farmer#cropExpenseList');
        Route::get('purchaseRequestList/{farmer_id}/{user_id}', [FarmerController::class, 'purchaseRequestList'])->name('farmer#purchaseRequestList');
        Route::get('purchaseList/{farmer_id}/{purchase_request_id}/{user_id}', [FarmerController::class, 'purchaseList'])->name('farmer#purchaseList');
        Route::get('paymentMethod/{user_id}', [FarmerController::class, 'paymentMethod'])->name('farmer#paymentMethod');
        Route::post('select', [FarmerController::class, 'select'])->name('farmer#select');
        Route::get('farmerDetail/{user_id}', [FarmerController::class, 'farmerDetail'])->name('farmer#farmerDetail');
        Route::get('farmerPayment/{farmer_id}/{purchase_request_id}/{user_id}/{purchase_id}', [FarmerController::class, 'farmerPayment'])->name('farmer#farmerPayment');
    });

    Route::group(['prefix' => 'broker'], function () {
        Route::get('accountList', [BrokerController::class, 'accountList'])->name('broker#accountList');
        Route::get('accountDetail/{user_id}', [BrokerController::class, 'accountDetail'])->name('broker#accountDetail');
        Route::post('select', [BrokerController::class, 'select'])->name('broker#select');
        Route::get('purchaseRequestList/{user_id}/{broker_id}', [BrokerController::class, 'purchaseRequestList'])->name('broker#purchaseRequestList');
        Route::get('purchaseList/{user_id}/{broker_id}', [BrokerController::class, 'purchaseList'])->name('broker#purchaseList');
        Route::get('warehouseList/{user_id}/{broker_id}', [BrokerController::class, 'warehouseList'])->name('broker#warehouseList');
        Route::get('buyerOrderList/{user_id}/{broker_id}', [BrokerController::class, 'buyerOrderList'])->name('broker#buyerOrderList');
        Route::get('buyerOrderDetail/{user_id}/{broker_id}/{buyer_order_id}',[BrokerController::class, 'buyerOrderDetail'])->name('broker#buyerOrderDetail');
        Route::get('brokerShipmentList/{user_id}/{broker_id}',[BrokerController::class, 'brokerShipmentList'])->name('admin#brokerShipmentList');
        Route::get('brokerShipmentDetail/{user_id}/{broker_id}/{shipment_id}',[BrokerController::class, 'brokerShipmentDetail'])->name('admin#brokerShipmentDetail');
        Route::get('paymentMethod/{user_id}', [BrokerController::class, 'paymentMethod'])->name('broker#paymentMethod');
        Route::post('paymentSelect', [BrokerController::class, 'paymentSelect'])->name('broker#paymentSelect');
        Route::get('batchList/{user_id}/{broker_id}/{warehouse_id}', [BrokerController::class, 'batchList'])->name('broker#batchList');
        Route::get('batchPurchaseList/{user_id}/{broker_id}/{warehouse_id}/{batch_id}', [BrokerController::class, 'batchPurchaseList'])->name('broker#batchPurchaseList');
        Route::get('invoiceList/{user_id}/{broker_id}/{buyer_order_id}', [BrokerController::class, 'invoiceList'])->name('broker#invoiceList');
        Route::get('brokerPaymentList/{user_id}/{broker_id}/{invoice_id}', [BrokerController::class, 'brokerPaymentList'])->name('broker#brokerPaymentList');
        Route::get('farmerPaymentList/{user_id}/{broker_id}/{purchase_id}', [BrokerController::class, 'farmerPaymentList'])->name('broker#farmerPaymentList');
    });

    Route::group(['prefix' => 'buyer'], function(){
        Route::get('accountList', [BuyerController::class, 'accountList'])->name('buyer#accountList');
        // Change Status
        Route::post('/change-status',[BuyerController::class, 'changeStatus'])->name('buyer#changeStatus');;
        // Account Detail
        Route::get('/account-detail/{user_id}',[BuyerController::class, 'accountDetail'])->name('buyer#accountDetail');;
        // Buyer Order List
        Route::get('/orders/{buyer_id}',[BuyerController::class, 'orderList'])->name('buyer#orderList');
        Route::get('order-detail/{id}',[BuyerController::class, 'orderDetail'])->name('buyer#orderDetail');
    });

    Route::group(['prefix' => 'driver'], function(){
        // Driver List
        Route::get('index', [AdminDriverController::class, 'index'])->name('admin#driver#list');
        // Approve Driver
        Route::patch('{id}/approve', [AdminDriverController::class, 'approve'])->name('admin#driver#approve');
        // Reject Driver
        Route::patch('{id}/reject', [AdminDriverController::class, 'reject'])->name('admin#driver#reject');
        // Suspend Driver
        Route::patch('{id}/suspend', [AdminDriverController::class, 'suspend'])->name('admin#driver#suspend');
        // Unsuspend Driver
        Route::patch('{id}/unsuspend', [AdminDriverController::class, 'unsuspend'])->name('admin#driver#unsuspend');
        Route::patch('/driver-payment/{id}/approve',[AdminDriverController::class, 'PaymentApprove'])->name('admin#driver#payment#approve');
        Route::patch('/driver-payment/{id}/reject',[AdminDriverController::class, 'PaymentReject'])->name('admin#driver#payment#reject');
        Route::patch('/driver-payment/{id}/pending',[AdminDriverController::class, 'PaymentPending'])->name('admin#driver#payment#pending');
    });

    Route::group(['prefix' => 'profile'], function () {
        Route::get('detail', [ProfileController::class, 'detail'])->name('profile#detail');
        Route::get('edit', [ProfileController::class, 'edit'])->name('profile#edit');
        Route::post('update', [ProfileController::class, 'update'])->name('admin#update');
        Route::get('passwordDirect', [ProfileController::class, 'passwordDirect'])->name('profile#passwordDirect');
        Route::post('passwordChange', [ProfileController::class, 'passwordChange'])->name('profile#passwordChange');
    });

});
