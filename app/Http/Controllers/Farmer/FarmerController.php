<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Buying_Station;
use Illuminate\Support\Facades\Auth;

class FarmerController extends Controller
{
    // dashboard
    public function farmerDashboard()
    {

        $station = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->first();

        $buyer = Buyer::where('user_id' , Auth::user()->id)
            ->first();

        return view('farmer.dashboard.dashboard', compact('station' , 'buyer'));

    }
}
