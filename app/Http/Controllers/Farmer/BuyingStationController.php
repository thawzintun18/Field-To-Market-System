<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Buying_Station;
use App\Models\Role;
use App\Models\User_Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BuyingStationController extends Controller
{
    //directPage
    public function directPage()
    {
        return view('farmer.buying_station.create');
    }

    //create
    public function create(Request $request)
    {

        $role_id = Role::where('name', 'ProcurementStaff')->value('id');

        $this->CheckData($request);

        $data = $this->GetData($request);

        Buying_Station::create($data);

        User_Role::create([
            'user_id' => Auth::user()->id,
            'role_id' => $role_id,
        ]);

        Alert::success('Success Title', 'အဝယ်ဒိုင်အဖြစ် အောင်မြင်စွာ မှတ်ပုံတင်ပြီးပါပြီ။');

        return to_route('farmer#dashboard');
    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'station_name' => 'required',
            'license_no'   => 'required',
            'address'      => 'required',
            'township'     => 'required',
            'state_region' => 'required',
            'latitude'     => 'required',
            'longitude'    => 'required',
        ]);
    }

    //GetData
    private function GetData($request)
    {
        return [
            'station_name'  => $request->station_name,
            'owner_user_id' => Auth::user()->id,
            'license_no'    => $request->license_no,
            'address'       => $request->address,
            'township'      => $request->township,
            'state_region'  => $request->state_region,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'status'        => 'pending',
        ];
    }
}
