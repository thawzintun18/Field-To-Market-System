<?php

use App\Http\Controllers\Broker\BrokerController;
use Illuminate\Support\Facades\Route;



Route::group(['prefix' => 'broker'] , function(){

    Route::get('brokerDashboard' , [BrokerController::class , 'brokerDashboard'])->name('broker#brokerDashboard');

});
