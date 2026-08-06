<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function driverDashboard(){
        return view('driver.dashboard.dashboard');
    }
}
