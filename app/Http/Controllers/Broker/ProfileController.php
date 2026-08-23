<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Buying_Station;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    //detail
    public function detail()
    {
        $profileDetail = User::where('id', Auth::user()->id)
            ->select(
                'name',
                'email',
                'phone',
                'profile',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude'
            )->first();

        $profileDetail->phone = $this->enToMmNumber($profileDetail->phone);

        return view('broker.profile.detail', compact('profileDetail'));
    }

    //edit
    public function edit()
    {
        return view('broker.profile.create');
    }

    //update
    public function update(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        if ($request->hasFile('profile')) {

            if (Auth::user()->profile == null) {

                if ($request->hasFile('profile')) {
                    $fileName = uniqid() . $request->file('profile')->getClientOriginalName();
                    $request->file('profile')->move(public_path() . '/FarmerProfileImg/', $fileName);
                    $data['profile'] = $fileName;
                }

            } else {

                unlink(public_path('FarmerProfileImg/' . Auth::user()->profile));

                if ($request->hasFile('profile')) {
                    $fileName = uniqid() . $request->file('profile')->getClientOriginalName();
                    $request->file('profile')->move(public_path() . '/FarmerProfileImg/', $fileName);
                    $data['profile'] = $fileName;
                }
            }

        } else {
            $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'ကိုယ်ရေးအချက်အလက်ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('brokerProfile#detail');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'name'          => 'required',
            'email'         => 'required',
            'phone'         => 'required',
            'profile_image' => 'file|mimes:jpg,jpeg,png,svg',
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
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'address'      => $request->address,
            'township'     => $request->township,
            'state_region' => $request->state_region,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
        ];
    }

    //passwordDirect
    public function passwordDirect()
    {
        return view('broker.profile.passwordChange');
    }

    //passwordChange
    public function passwordChange(Request $request)
    {

        if (Hash::check($request->old_password, Auth::user()->password)) {

            $this->PasswordCheckData($request);

            User::where('id', Auth::user()->id)
                ->update(['password' => Hash::make($request->new_password)]);

            Alert::success(
                'အောင်မြင်ပါသည်',
                'စကားဝှက်ကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။'
            );

            return back();

        } else {

            Alert::error(
                'စကားဝှက် ပြောင်းလဲခြင်း မအောင်မြင်ပါ',
                'လက်ရှိ စကားဝှက်နှင့် ကိုက်ညီမှုမရှိပါ။ ထပ်မံကြိုးစားပါ။'
            );

            return back();

        }

    }

    //PasswordCheckData
    private function PasswordCheckData($request)
    {
        $request->validate([
            'old_password'              => 'required',
            'new_password'              => 'required',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        // $request->validate([
        //     'old_password' => ['required', Password::min(6)
        //             ->max(8)
        //             ->mixedCase()
        //             ->letters()
        //             ->numbers()
        //             ->symbols()],
        //     'new_password' => ['required', Password::min(6)
        //             ->max(8)
        //             ->mixedCase()
        //             ->letters()
        //             ->numbers()
        //             ->symbols()],
        //     'con_password' => ['required', Password::min(6)
        //             ->max(8)
        //             ->mixedCase()
        //             ->letters()
        //             ->numbers()
        //             ->symbols(), 'same:new_password'],
        // ]);

    }

    //brokerDetail
    public function brokerDetail()
    {

        $buyingStation = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->select(
                'id',
                'station_name',
                'license_no',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude'
            )
            ->first();

        $latitudeMM = $this->enToMmNumber($buyingStation->latitude);

        $longitudeMM = $this->enToMmNumber($buyingStation->longitude);

        return view('broker.profile.brokerDetail', compact('buyingStation', 'latitudeMM', 'longitudeMM'));
    }

    //brokerEdit
    public function brokerEdit()
    {

        $buyingStation = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->select(
                'id',
                'station_name',
                'license_no',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude'
            )
            ->first();

        return view('broker.profile.brokerEdit', compact('buyingStation'));

    }

    //brokerUpdate
    public function brokerUpdate(Request $request)
    {

        $this->BrokerCheckData($request);

        $data = $this->BrokerGetData($request);

        Buying_Station::where('owner_user_id', Auth::user()->id)
            ->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'အဝယ်ဒိုင်အချက်အလက်ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('brokerProfile#brokerDetail');

    }

    //BrokerCheckData
    private function BrokerCheckData($request)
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

    private function BrokerGetData($request)
    {
        return [
            'station_name' => $request->station_name,
            'license_no'   => $request->license_no,
            'address'      => $request->address,
            'township'     => $request->township,
            'state_region' => $request->state_region,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
        ];

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
