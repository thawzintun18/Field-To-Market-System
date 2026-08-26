<?php

use App\Http\Controllers\Broker\BatchController;
use App\Http\Controllers\Broker\BrokerController;
use App\Http\Controllers\Broker\BrokerPaymentController;
use App\Http\Controllers\Broker\BrokerPaymentMethod;
use App\Http\Controllers\Broker\BuyerOrderController;
use App\Http\Controllers\Broker\InvoiceController;
use App\Http\Controllers\Broker\ProfileController;
use App\Http\Controllers\Broker\PurchaseController;
use App\Http\Controllers\Broker\PurchasePaymentController;
use App\Http\Controllers\Broker\PurchaseRequestController;
use App\Http\Controllers\Broker\QualityCheckController;
use App\Http\Controllers\Broker\QualityGradeController;
use App\Http\Controllers\Broker\ShipmentController;
use App\Http\Controllers\Broker\WarehouseController;
// use App\Http\Controllers\Buyer\BuyerShipmentController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'broker', 'middleware' => 'BrokerMiddleware'], function () {

    Route::get('brokerDashboard', [BrokerController::class, 'brokerDashboard'])->name('broker#brokerDashboard');

    Route::group(['prefix' => 'purchase_request'], function () {
        Route::get('farmer_crop_list', [PurchaseRequestController::class, 'farmer_crop_list'])->name('purchase_request#farmer_crop_list');
        Route::get('farmer_crop_detail/{id}', [PurchaseRequestController::class, 'farmer_crop_detail'])->name('purchase_request#farmer_crop_detail');
        Route::get('directPage/{id}', [PurchaseRequestController::class, 'directPage'])->name('purchase_request#directPage');
        Route::post('create', [PurchaseRequestController::class, 'create'])->name('purchase_request#create');
        Route::get('list', [PurchaseRequestController::class, 'list'])->name('purchase_request#list');
        Route::get('delete/{id}', [PurchaseRequestController::class, 'delete'])->name('purchase_request#delete');
        Route::get('edit/{id}', [PurchaseRequestController::class, 'edit'])->name('purchase_request#edit');
        Route::post('update/{id}', [PurchaseRequestController::class, 'update'])->name('purchase_request#update');
    });

    Route::group(['prefix' => 'purchase'], function () {
        Route::get('directPage/{id}/{purchase_request_id}', [PurchaseController::class, 'directPage'])->name('purchase#directPage');
        Route::post('create', [PurchaseController::class, 'create'])->name('purchase#create');
        Route::get('list', [PurchaseController::class, 'list'])->name('purchase#list');
        Route::get('delete/{id}', [PurchaseController::class, 'delete'])->name('purchase#delete');
        Route::get('detail/{id}', [PurchaseController::class, 'detail'])->name('purchase#detail');
    });

    Route::group(['prefix' => 'quality_grade'], function () {
        Route::get('directPage', [QualityGradeController::class, 'directPage'])->name('quality_grade#directPage');
        Route::post('create', [QualityGradeController::class, 'create'])->name('quality_grade#create');
        Route::get('checkGrade', [QualityGradeController::class, 'checkGrade'])->name('quality_grade#checkGrade');
        Route::get('list', [QualityGradeController::class, 'list'])->name('quality_grade#list');
        Route::get('delete/{id}', [QualityGradeController::class, 'delete'])->name('quality_grade#delete');
        Route::get('edit/{id}', [QualityGradeController::class, 'edit'])->name('quality_grade#edit');
        Route::post('update/{id}', [QualityGradeController::class, 'update'])->name('quality_grade#update');
    });

    Route::group(['prefix' => 'quality_check'], function () {
        Route::get('directPage/{id}', [QualityCheckController::class, 'directPage'])->name('quality_check#directPage');
        Route::post('create', [QualityCheckController::class, 'create'])->name('quality_check#create');
        Route::get('list', [QualityCheckController::class, 'list'])->name('quality_check#list');
        Route::get('delete/{id}', [QualityCheckController::class, 'delete'])->name('quality_check#delete');
        Route::get('edit/{id}', [QualityCheckController::class, 'edit'])->name('quality_check#edit');
        Route::post('update/{id}', [QualityCheckController::class, 'update'])->name('quality_check#update');
    });

    Route::group(['prefix' => 'warehouse'], function () {
        Route::get('directPage', [WarehouseController::class, 'directPage'])->name('warehouse#directPage');
        Route::post('create', [WarehouseController::class, 'create'])->name('warehouse#create');
        Route::get('delete/{id}', [WarehouseController::class, 'delete'])->name('warehouse#delete');
        Route::get('edit/{id}', [WarehouseController::class, 'edit'])->name('warehouse#edit');
        Route::post('update/{id}', [WarehouseController::class, 'update'])->name('warehouse#update');
        Route::get('detail/{id}', [WarehouseController::class, 'detail'])->name('warehouse#detail');
    });

    Route::group(['prefix' => 'batch'], function () {
        Route::get('directPage/{id}', [BatchController::class, 'directPage'])->name('batch#directPage');
        Route::post('create', [BatchController::class, 'create'])->name('batch#create');
        Route::get('detail/{id}', [BatchController::class, 'detail'])->name('batch#detail');
    });

    Route::group(['prefix' => 'buyerOrder'], function () {
        Route::get('list', [BuyerOrderController::class, 'list'])->name('buyerOrder#list');
        Route::post('select', [BuyerOrderController::class, 'select'])->name('buyerOrder#select');
        Route::get('detail/{id}', [BuyerOrderController::class, 'detail'])->name('buyerOrder#detail');
    });

    Route::group(['prefix' => 'invoice'], function () {
        Route::get('directPage/{id}', [InvoiceController::class, 'directPage'])->name('invoice#directPage');
        Route::post('create', [InvoiceController::class, 'create'])->name('invoice#create');
        Route::get('edit/{id}', [InvoiceController::class, 'edit'])->name('invoice#edit');
        Route::post('update/{id}', [InvoiceController::class, 'update'])->name('invoice#update');
        Route::get('delete/{id}', [InvoiceController::class, 'delete'])->name('invoice#delete');
    });

    Route::group(['prefix' => 'purchase_payment'], function () {
        Route::get('showPage/{id}', [PurchasePaymentController::class, 'showPage'])->name('puchasePayment#show');
        Route::get('directPage/{id}', [PurchasePaymentController::class, 'directPage'])->name('purchasePayment#directPage');
        Route::post('create', [PurchasePaymentController::class, 'create'])->name('purchasePayment#create');
    });

    Route::group(['prefix' => 'brokerPaymentMethod'], function () {
        Route::get('directPage', [BrokerPaymentMethod::class, 'directPage'])->name('brokerPaymentMethod#directPage');
        Route::post('create', [BrokerPaymentMethod::class, 'create'])->name('brokerPaymentMethod#create');
        Route::get('delete/{id}', [BrokerPaymentMethod::class, 'delete'])->name('brokerPaymentMethod#delete');
        Route::get('edit/{id}', [BrokerPaymentMethod::class, 'edit'])->name('brokerPaymentMethod#edit');
        Route::post('update/{id}', [BrokerPaymentMethod::class, 'update'])->name('brokerPaymentMethod#update');
    });

    Route::group(['prefix' => 'brokerPayment'], function () {
        Route::get('list/{id}', [BrokerPaymentController::class, 'list'])->name('brokerPayment#list');
    });

    Route::group(['prefix' => 'brokerProfile'], function () {
        Route::get('detail', [ProfileController::class, 'detail'])->name('brokerProfile#detail');
        Route::get('edit', [ProfileController::class, 'edit'])->name('brokerProfile#edit');
        Route::post('update', [ProfileController::class, 'update'])->name('brokerProfile#update');
        Route::get('passwordDirect', [ProfileController::class, 'passwordDirect'])->name('brokerProfile#passwordDirect');
        Route::post('passwordChange', [ProfileController::class, 'passwordChange'])->name('brokerProfile#passwordChange');
        Route::get('brokerDetail', [ProfileController::class, 'brokerDetail'])->name('brokerProfile#brokerDetail');
        Route::get('brokerEdit', [ProfileController::class, 'brokerEdit'])->name('brokerProfile#brokerEdit');
        Route::post('brokerUpdate', [ProfileController::class, 'brokerUpdate'])->name('brokerProfile#brokerUpdate');
    });

    Route::group(['prefix' => 'fuel'], function () {
        Route::get('create/{buyerOrderId}/{driver_id}', [ShipmentController::class, 'fuelCreate'])->name('broker#fuel#create');
        Route::post('store', [ShipmentController::class, 'fuelStore'])->name('broker#fuel#store');
    });

    Route::group(['prefix' => 'shipment'], function () {
        Route::get('list', [ShipmentController::class, 'shipmentList'])->name('broker#shipment#list');
        Route::get('orderShipment', [ShipmentController::class, 'orderShipmentList'])->name('broker#orderShipment#list');
        Route::get('driverList/{buyerOrderId}/{shipmentId?}', [ShipmentController::class, 'driverList'])->name('broker#driverList');
        Route::get('detail/{id}', [ShipmentController::class, 'detail'])->name('broker#shipment#detail');
        // Route::get('directShipmentPage/{buyerOrderId}', [ShipmentController::class, 'directShipmentPage'])->name('broker#directShipment');
        Route::get('create/{buyerOrderId}/{driver_id}', [ShipmentController::class, 'create'])->name('broker#shipment#create');
        Route::post('store', [ShipmentController::class, 'store'])->name('broker#shipment#store');

        // Delivery Fee Payment Page
        Route::get('shipment/{id}/delivery-fee',[ShipmentController::class, 'deliveryFeePage'])->name('broker#shipment#deliveryFee');
        // Submit Delivery Fee Payment
        Route::post('shipment/{id}/delivery-fee/payment',[ShipmentController::class, 'storeDeliveryFeePayment'])->name('broker#shipment#storeDeliveryFeePayment');

    });

    // Route::group(['prefix' => 'orderShipment'], function(){
    //     Route::get('list', [OrderShipmentController::class, 'list'])->name('broker#orderShipment#list');
    // });
});
