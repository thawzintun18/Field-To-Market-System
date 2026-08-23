<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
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
        return view('buyer.profile.detail');
    }

    //edit
    public function edit()
    {
        return view('buyer.profile.edit');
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

        return to_route('BuyerProfile#detail');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'name'         => 'required',
            'email'        => 'required',
            'phone'        => 'required',
            'profile'      => 'file|mimes:jpg,jpeg,png,svg',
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
        return view('buyer.profile.passwordChange');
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

    //buyerDetail
    public function buyerDetail()
    {

        $buyerDetail = Buyer::where('user_id', Auth::user()->id)
            ->select(
                'business_name',
                'license_no',
                'phone',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude'
            )
            ->first();

        // dd($buyerDetail->toarray());

        $phoneMM = $this->enToMmNumber($buyerDetail->phone);

        $latitudeMM = $this->enToMmNumber($buyerDetail->latitude);

        $longitudeMM = $this->enToMmNumber($buyerDetail->longitude);

        return view('buyer.profile.buyerDetail', compact('buyerDetail', 'latitudeMM', 'longitudeMM', 'phoneMM'));
    }

    //buyerEdit
    public function buyerEdit()
    {
        $buyerDetail = Buyer::where('user_id', Auth::user()->id)
            ->select(
                'business_name',
                'license_no',
                'phone',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude'
            )
            ->first();

        return view('buyer.profile.buyerEdit', compact('buyerDetail'));

    }

    //buyerUpdate
    public function buyerUpdate(Request $request)
    {

        $this->BrokerCheckData($request);

        $data = $this->BrokerGetData($request);

        Buyer::where('user_id', Auth::user()->id)
            ->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'ကုမ္ပဏီအချက်အလက်ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('BuyerProfile#buyerDetail');

    }

    //BrokerCheckData
    private function BrokerCheckData($request)
    {
        $request->validate([
            'business_name' => 'required',
            'license_no'    => 'required',
            'phone'         => 'required',
            'address'       => 'required',
            'township'      => 'required',
            'state_region'  => 'required',
            'latitude'      => 'required',
            'longitude'     => 'required',
        ]);

    }

    //BrokerGetData
    private function BrokerGetData($request)
    {
        return [
            'business_name' => $request->business_name,
            'license_no'    => $request->license_no,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'township'      => $request->township,
            'state_region'  => $request->state_region,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
        ];

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
