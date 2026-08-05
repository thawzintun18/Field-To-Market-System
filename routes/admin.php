<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'admin' , 'middleware' => 'AdminMiddleware'] , function(){

    Route::get('adminDashboard' , [AdminController::class , 'adminDashboard'])->name('admin#adminDashboard');

});
