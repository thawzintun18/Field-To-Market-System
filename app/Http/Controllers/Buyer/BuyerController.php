<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;


class BuyerController extends Controller
{
    //dashboard
    public function buyerDashboard(){
        return view('buyer.dashboard.dashboard');
    }
}
