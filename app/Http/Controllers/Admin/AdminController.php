<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    //adminDashboard
    public function adminDashboard(){
        return view('admin.dashboard.dashboard');
    }
}
