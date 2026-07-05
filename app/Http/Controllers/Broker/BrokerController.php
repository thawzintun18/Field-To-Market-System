<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;


class BrokerController extends Controller
{
    //brokerDashboard
    public function brokerDashboard(){
        return view('broker.dashboard.dashboard');
    }
}
