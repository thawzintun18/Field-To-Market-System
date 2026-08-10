<?php
namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Buying_Station;
use App\Models\Driver;
use App\Models\User_Role;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // driectPage
    public function driectPage()
    {

        $redirect = User_Role::leftJoin('roles', 'user__roles.role_id', 'roles.id')
            ->select('user__roles.*', 'roles.name')
            ->where('user__roles.user_id', Auth::user()->id)
            ->where('roles.name' , 'Farmer')
            ->first();

        $station = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->first();

        $buyer = Buyer::where('user_id' , Auth::user()->id)
            ->first();

            $driver = Driver::where('user_id', Auth::user()->id)->first();

        return view('authentication.home.redirect', compact('redirect' , 'station' , 'buyer', 'driver'));
    }

    //delete
    public function farmerdelete($userId, $roleId)
    {

        User_Role::where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();

        return back();

    }

    //delete
    public function brokerdelete($userId, $roleId)
    {

        User_Role::where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();

        if($roleId == 2){
            Buying_Station::where('owner_user_id' , $userId)->delete();
        }

        return back();

    }

    //delete
    public function buyerdelete($userId, $roleId)
    {

        User_Role::where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();

        if($roleId == 3){
            Buyer::where('user_id' , $userId)->delete();
        }

        return back();

    }

    //delete
    public function driverdelete($userId, $roleId)
    {

        User_Role::where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();

        if($roleId == 5){
            Driver::where('user_id' , $userId)->delete();
        }

        return back();

    }
}
