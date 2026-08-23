<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Role;
use App\Models\User_Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BuyerController extends Controller
{
    //directPage
    public function directPage()
    {
        return view('farmer.buyer.create');
    }

    //create
    public function create(Request $request)
    {

        $role_id = Role::where('name', 'Buyer')->value('id');

        $this->CheckData($request);

        $data = $this->GetData($request);

        Buyer::create($data);

        User_Role::create([
            'user_id' => Auth::user()->id,
            'role_id' => $role_id,
        ]);

        Alert::success('Success Title', 'ဝယ်ယူသူအဖြစ် အောင်မြင်စွာ မှတ်ပုံတင်ပြီးပါပြီ။');

        return to_route('farmer#dashboard');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'business_name' => 'required',
            'license_no'    => 'required',
            'phone'         => 'required|min:5|max:12',
            'address'       => 'required',
            'township'      => 'required',
            'state_region'  => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',

        ]);
    }

    //GetData
    private function GetData($request)
    {
        return [
            'user_id'       => Auth::user()->id,
            'business_name' => $request->business_name,
            'license_no'    => $request->license_no,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'township'      => $request->township,
            'state_region'  => $request->state_region,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'status'        => 'pending',
        ];
    }
}
