<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        if (!$driver) {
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


    /**
     * Go Online
     */
    public function goOnline()
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (!$driver) {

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
                'is_online' => true,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'သင်သည် ယခု Online ဖြစ်နေပါပြီ။'
        );
    }

    /**
     * Go Offline
     */
    public function goOffline()
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();


        if (!$driver) {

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
                'inTransit'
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
                'is_online' => false,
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
                'users.email'
            )
            ->first();

        if (! $driver) {
            abort(403);
        }

        return view('driver.dashboard.profile', compact('driver'));
    }




    public function scopeAvailable($query)
    {
        return $query
            ->where('status', 'approved')
            ->where('is_online', true);
    }
    // $drivers = Driver::available()->get();
}
