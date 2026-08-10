<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Role;
use App\Models\User_Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class DriverController extends Controller
{
    //directPage
    public function directPage()
    {
        return view('farmer.driver.create');
    }

    //create
    public function create(Request $request)
    {

        $role_id = Role::where('name', 'Driver')->value('id');

        $this->CheckData($request);

        $data = $this->GetData($request);

        // dd($data);

        // Vehicle Image Upload
        if ($request->hasFile('vehicle_image')) {
            $image = $request->file('vehicle_image');
            $fileName = uniqid() . '_' . $image->getClientOriginalName();
            $image->move(
                public_path('DriverVehicle'),
                $fileName
            );
            $data['vehicle_image'] = $fileName;
        }

        Driver::create($data);

        User_Role::create([
            'user_id' => Auth::user()->id,
            'role_id' => $role_id,
        ]);

        Alert::success('Success Title', 'ယာဉ်မောင်းသူအဖြစ် အောင်မြင်စွာ မှတ်ပုံတင်ပြီးပါပြီ။');

        return to_route('farmer#dashboard');

    }

    private function CheckData($request)
    {
        $request->validate([
            // 'name'            => 'required|string|max:100',
            'phone'           => 'required|string|max:20',
            // 'email'           => 'nullable|email|max:100',
            'gender'          => 'required|in:Male,Female',
            'date_of_birth'   => 'required|date',
            'nrc'             => 'required|string|max:50|unique:drivers,nrc',
            'address'         => 'required|string',
            'township'        => 'required|string|max:100',
            'state_region'    => 'required|string|max:100',
            'license_number'  =>
            'required|string|max:100|unique:drivers,license_number',
            'license_expiry'  =>
            'required|date|after:today',
            'experience_year' =>
            'nullable|integer|min:0',
            'vehicle_image'   =>
            'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'vehicle_type'    =>
            'required|string|max:50',
            'vehicle_brand'   =>
            'nullable|string|max:100',
            'vehicle_model'   =>
            'nullable|string|max:100',
            'vehicle_number'  =>
            'required|string|max:50|unique:drivers,vehicle_number',
            'load_capacity'   =>
            'required|numeric|min:1',
        ]);
    }
    // for update
    // 'nrc' => 'required|unique:drivers,nrc,' . $request->id,
    // 'license_number' => 'required|unique:drivers,license_number,' . $request->id,
    // 'vehicle_number' => 'required|unique:drivers,vehicle_number,' . $request->id,

    private function getData($request)
    {
        return [
            'user_id'         => auth()->id(),

            'gender'          => $request->gender,
            'date_of_birth'   => $request->date_of_birth,
            'phone'           => $request->phone,
            'nrc'             => $request->nrc,
            'address'         => $request->address,
            'township'        => $request->township,
            'state_region'    => $request->state_region,

            'license_number'  => $request->license_number,
            'license_expiry'  => $request->license_expiry,
            'experience_year' => $request->experience,

            'vehicle_type'    => $request->vehicle_type,
            'vehicle_brand'   => $request->vehicle_brand,
            'vehicle_model'   => $request->vehicle_model,
            'vehicle_number'  => $request->vehicle_number,
            'load_capacity'   => $request->capacity,
            'status'          => 'pending',

            // 'availability'     => 'Available',
            // 'is_verified'      => false,

        ];
    }
}
