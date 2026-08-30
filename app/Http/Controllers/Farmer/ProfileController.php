<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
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
        return view('farmer.profile.detail');
    }

    //edit
    public function edit()
    {
        return view('farmer.profile.edit');
    }

    //update
    public function update(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        if ($request->hasFile('profile')) {

            $file = $request->file('profile');

            // Old profile image delete from both folders
            if (Auth::user()->profile) {

                $farmerOldPath = public_path(
                    'FarmerProfileImg/' . Auth::user()->profile
                );

                $driverOldPath = public_path(
                    'DriverImages/' . Auth::user()->profile
                );

                if (file_exists($farmerOldPath)) {
                    unlink($farmerOldPath);
                }

                if (file_exists($driverOldPath)) {
                    unlink($driverOldPath);
                }
            }

            // Generate file name
            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            // Move uploaded file to FarmerProfileImg
            $file->move(
                public_path('FarmerProfileImg'),
                $fileName
            );

            // Copy same image to DriverImages
            copy(
                public_path('FarmerProfileImg/' . $fileName),
                public_path('DriverImages/' . $fileName)
            );

            // Save filename only
            $data['profile'] = $fileName;

        } else {

            $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'ကိုယ်ရေးအချက်အလက်ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('farmerProfile#detail');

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
        return view('farmer.profile.passwordChange');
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

        // $request->validate([
        //     'old_password' => [
        //         'required',
        //         'current_password',
        //     ],

        //     'new_password' => [
        //         'required',
        //         'string',
        //         'min:8',
        //         'confirmed',
        //         'different:old_password',
        //     ],
        // ], [
        //     'old_password.required'         =>
        //     'လက်ရှိစကားဝှက်ထည့်ပေးပါ။',

        //     'old_password.current_password' =>
        //     'လက်ရှိစကားဝှက် မှားယွင်းနေပါသည်။',

        //     'new_password.required'         =>
        //     'စကားဝှက်အသစ်ထည့်ပေးပါ။',

        //     'new_password.min'              =>
        //     'စကားဝှက်အသစ်သည် အနည်းဆုံး ၈ လုံးရှိရပါမည်။',

        //     'new_password.confirmed'        =>
        //     'စကားဝှက်အသစ်နှင့် အတည်ပြုစကားဝှက် မကိုက်ညီပါ။',

        //     'new_password.different'        =>
        //     'စကားဝှက်အသစ်သည် လက်ရှိစကားဝှက်နှင့် မတူရပါ။',
        // ]);

    }

}
