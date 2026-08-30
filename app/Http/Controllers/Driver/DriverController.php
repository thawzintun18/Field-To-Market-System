<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

// use Illuminate\Support\Facades\Request;

class DriverController extends Controller
{
    /**
     * Driver Dashboard
     */
    public function dashboard()
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {
            abort(403, 'Driver account မတွေ့ရှိပါ။');
        }

        /*
        |--------------------------------------------------------------------------
        | Shipment Summary
        |--------------------------------------------------------------------------
        */

        $pendingCount = DB::table('shipments')
            ->where('driver_id', $driver->id)
            ->where('status', 'pending')
            ->count();

        $shippedCount = DB::table('shipments')
            ->where('driver_id', $driver->id)
            ->where('status', 'shipped')
            ->count();

        $inTransitCount = DB::table('shipments')
            ->where('driver_id', $driver->id)
            ->where('status', 'inTransit')
            ->count();

        $deliveredCount = DB::table('shipments')
            ->where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Recent Shipments
        |--------------------------------------------------------------------------
        */

        $shipments = DB::table('shipments')
            ->leftJoin(
                'buyer_orders',
                'shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('shipments.driver_id', $driver->id)
            ->select(
                'shipments.*',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'crops.name as crop_name'
            )
            ->orderByDesc('shipments.id')
            ->limit(5)
            ->get();
        // dd($shipments->toarray());

        return view(
            'driver.dashboard.dashboard',
            compact(
                'driver',
                'shipments',
                'pendingCount',
                'shippedCount',
                'inTransitCount',
                'deliveredCount'
            )
        );
    }
    public function goOnline()
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {

            return back()->with(
                'error',
                'Driver account မတွေ့ရှိပါ။'
            );

        }

        // Approved Driver ပဲ Online လုပ်ခွင့်ရှိ
        if ($driver->status !== 'approved') {

            return back()->with(
                'error',
                'သင်၏ Driver Account ကို အတည်ပြုပြီးမှ Online ဖြစ်နိုင်ပါသည်။'
            );

        }

        DB::table('drivers')
            ->where('id', $driver->id)
            ->update([
                'is_online'  => true,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'သင်သည် ယခု Online ဖြစ်နေပါပြီ။'
        );
    }
    public function goOffline()
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {

            return back()->with(
                'error',
                'Driver account မတွေ့ရှိပါ။'
            );

        }

        // Active Shipment ရှိ/မရှိ စစ်
        $activeShipment = DB::table('shipments')
            ->where('driver_id', $driver->id)
            ->whereIn('status', [
                'pending',
                'shipped',
                'inTransit',
            ])
            ->exists();

        if ($activeShipment) {

            return back()->with(
                'error',
                'လက်ရှိ Active Shipment ရှိနေသောကြောင့် Offline ပြောင်း၍မရပါ။'
            );

        }

        DB::table('drivers')
            ->where('id', $driver->id)
            ->update([
                'is_online'  => false,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'သင်သည် ယခု Offline ဖြစ်နေပါပြီ။'
        );
    }

    public function profile()
    {
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->join('users', 'drivers.user_id', '=', 'users.id')
            ->where('drivers.user_id', $userId)
            ->select(
                // Driver
                'drivers.id as driver_id',
                'drivers.gender',
                'drivers.phone',
                'drivers.date_of_birth',
                'drivers.nrc',
                'drivers.address',
                'drivers.township',
                'drivers.state_region',
                'drivers.latitude',
                'drivers.longitude',

                // License
                'drivers.license_number',
                'drivers.license_expiry',
                'drivers.experience_year',

                // Vehicle
                'drivers.vehicle_image',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number',
                'drivers.load_capacity',
                'drivers.fuel_type',
                'drivers.fuel_consumption',

                // Driver status
                'drivers.status as driver_status',

                // User
                'users.name',
                'users.email',
                'users.profile'
            )
            ->first();
        // dd($driver->profile);

        if (! $driver) {
            abort(403);
        }

        return view('driver.dashboard.profile', compact('driver'));
    }

    public function editProfile()
    {
        $user   = Auth::user();
        $driver = Driver::where('user_id', Auth::id())->firstOrFail();

        return view('driver.profile.edit', compact('driver', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $driver = Driver::where('user_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([

            // User
            'name'             => 'required|string|max:100',
            'nickname'         => 'nullable|string|max:100',
            'email'            => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            // Common
            'phone'            => 'required|string|max:20',
            'address'          => 'required|string|max:1000',
            'township'         => 'required|string|max:100',
            'state_region'     => 'required|string|max:100',

            // Location
            'latitude'         => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude'        => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            // Driver
            'gender'           => 'required|in:Male,Female',

            'date_of_birth'    => [
                'required',
                'date',
                'before:today',
            ],

            'nrc'              => [
                'required',
                'string',
                'max:50',
                'unique:drivers,nrc,' . $driver->id,
            ],

            // License
            'license_number'   => [
                'required',
                'string',
                'max:100',
                'unique:drivers,license_number,' . $driver->id,
            ],

            'license_expiry'   => [
                'required',
                'date',
                'after:today',
            ],

            'experience_year'  => [
                'nullable',
                'integer',
                'min:0',
                'max:70',
            ],

            // Profile
            'profile'          => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            // Vehicle
            'vehicle_image'    => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'vehicle_type'     => [
                'required',
                'string',
                'max:100',
            ],

            'vehicle_brand'    => [
                'nullable',
                'string',
                'max:100',
            ],

            'vehicle_model'    => [
                'nullable',
                'string',
                'max:100',
            ],

            'vehicle_number'   => [
                'required',
                'string',
                'max:50',
                'unique:drivers,vehicle_number,' . $driver->id,
            ],

            'load_capacity'    => [
                'required',
                'numeric',
                'gt:0',
                'max:1000',
            ],

            'fuel_type'        => [
                'nullable',
                'string',
                'max:50',
            ],

            'fuel_consumption' => [
                'nullable',
                'numeric',
                'gt:0',
                'max:100',
            ],
        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Update Users
            |--------------------------------------------------------------------------
            */

            $user->update([
                'name'         => $validated['name'],
                'nickname'     => $validated['nickname'] ?? null,
                'email'        => $validated['email'],
                'phone'        => $validated['phone'],
                'address'      => $validated['address'],
                'township'     => $validated['township'],
                'state_region' => $validated['state_region'],
                'latitude'     => $validated['latitude'],
                'longitude'    => $validated['longitude'],
            ]);

            /*
            |--------------------------------------------------------------------------
            | Profile Image
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('profile')) {

            // Delete old profile image from both folders
            if ($user->profile) {

                $driverOldPath = public_path(
                    'DriverImages/' . $user->profile
                );

                $farmerOldPath = public_path(
                    'FarmerProfileImg/' . $user->profile
                );

                if (file_exists($driverOldPath)) {
                    unlink($driverOldPath);
                }

                if (file_exists($farmerOldPath)) {
                    unlink($farmerOldPath);
                }
            }

            // Get uploaded file
            $file = $request->file('profile');

            // Original file name
            $profileName = $file->getClientOriginalName();

            // Save to DriverImages
            $file->move(
                public_path('DriverImages'),
                $profileName
            );

            // Copy Driver image to FarmerProfileImg
            copy(
                public_path('DriverImages/' . $profileName),
                public_path('FarmerProfileImg/' . $profileName)
            );

            // Save filename only in database
            $user->update([
                'profile' => $profileName,
            ]);
        }

            /*
            |--------------------------------------------------------------------------
            | Update Drivers
            |--------------------------------------------------------------------------
            */

            $driver->update([
                'gender'           => $validated['gender'],
                'phone'            => $validated['phone'],
                'date_of_birth'    => $validated['date_of_birth'],
                'nrc'              => $validated['nrc'],

                'address'          => $validated['address'],
                'township'         => $validated['township'],
                'state_region'     => $validated['state_region'],

                'latitude'         => $validated['latitude'],
                'longitude'        => $validated['longitude'],

                'license_number'   => $validated['license_number'],
                'license_expiry'   => $validated['license_expiry'],
                'experience_year'  => $validated['experience_year'] ?? null,

                'vehicle_type'     => $validated['vehicle_type'],
                'vehicle_brand'    => $validated['vehicle_brand'] ?? null,
                'vehicle_model'    => $validated['vehicle_model'] ?? null,
                'vehicle_number'   => $validated['vehicle_number'],
                'load_capacity'    => $validated['load_capacity'],
                'fuel_type'        => $validated['fuel_type'] ?? null,
                'fuel_consumption' => $validated['fuel_consumption'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Vehicle Image
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('vehicle_image')) {

                // Old image delete
                // dd($driver->vehicle_image);
                if (
                    $driver->vehicle_image &&
                    file_exists(public_path('DriverVehicle/' . $driver->vehicle_image))
                ) {
                    unlink(public_path('DriverVehicle/' . $driver->vehicle_image));
                }

                $image = $request->file('vehicle_image');

                $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

                $image->move(
                    public_path('DriverVehicle'),
                    $imageName
                );

                $driver->vehicle_image = $imageName;
                $driver->save();
            }

            /*
            |--------------------------------------------------------------------------
            | Commit
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return redirect()
                ->route('driver#profile')
                ->with(
                    'success',
                    'Profile အချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။'
                );

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Profile ပြင်ဆင်ရာတွင် အမှားတစ်ခု ဖြစ်ပေါ်ခဲ့ပါသည်။'
                );
        }
    }

    public function passwordDirect()
    {
        return view('driver.dashboard.passwordChange');
    }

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

            return to_route('driver#dashboard');

        } else {

            Alert::error(
                'စကားဝှက် ပြောင်းလဲခြင်း မအောင်မြင်ပါ',
                'လက်ရှိ စကားဝှက်နှင့် ကိုက်ညီမှုမရှိပါ။ ထပ်မံကြိုးစားပါ။'
            );

            return back();

        }

    }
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

    public function scopeAvailable($query)
    {
        return $query
            ->where('status', 'approved')
            ->where('is_online', true);
    }
    // $drivers = Driver::available()->get();
}
