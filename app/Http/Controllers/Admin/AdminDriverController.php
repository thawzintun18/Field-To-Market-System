<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDriverController extends Controller
{
    /**
     * Driver List
     */
    public function index(Request $request)
    {
        $driverSummary = [
            'total'     => DB::table('drivers')->count(),

            'pending'   => DB::table('drivers')
                ->where('status', 'pending')
                ->count(),

            'approved'  => DB::table('drivers')
                ->where('status', 'approved')
                ->count(),

            'rejected'  => DB::table('drivers')
                ->where('status', 'rejected')
                ->count(),

            'suspended' => DB::table('drivers')
                ->where('status', 'suspended')
                ->count(),

            'online'    => DB::table('drivers')
                ->where('is_online', 1)
                ->count(),
        ];

        $query = DB::table('drivers')
            ->leftJoin('users', 'drivers.user_id', '=', 'users.id')
            ->select(
                'drivers.*',
                'users.name',
                'users.email'
            );

        // Status Filter
        if ($request->status) {
            $query->where('drivers.status', $request->status);
        }

        // Search
        if ($request->search) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('drivers.phone', 'like', "%{$search}%")
                    ->orWhere('drivers.nrc', 'like', "%{$search}%")
                    ->orWhere('drivers.license_number', 'like', "%{$search}%")
                    ->orWhere('drivers.vehicle_brand', 'like', "%{$search}%")
                    ->orWhere('drivers.vehicle_model', 'like', "%{$search}%");

            });
        }

        $drivers = $query
            ->orderByDesc('drivers.id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.driver.list', compact('drivers', 'driverSummary'));
    }

    /**
     * Approve Driver
     */
    public function approve($id)
    {
        $driver = DB::table('drivers')
            ->where('id', $id)
            ->first();

        if (! $driver) {
            return back()->with(
                'error',
                'Driver မတွေ့ရှိပါ။'
            );
        }

        // Pending / Rejected Driver ကို Approve ပြန်လုပ်နိုင်
        if (! in_array($driver->status, ['pending', 'rejected'])) {
            return back()->with(
                'error',
                'Pending သို့မဟုတ် Rejected Driver ကိုသာ Approve လုပ်နိုင်ပါသည်။'
            );
        }

        DB::table('drivers')
            ->where('id', $id)
            ->update([
                'status'     => 'approved',
                'is_online'  => false,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Driver ကို အောင်မြင်စွာ Approve လုပ်ပြီးပါပြီ။'
        );
    }

    /**
     * Reject Driver
     */
    public function reject($id)
    {
        $driver = DB::table('drivers')
            ->where('id', $id)
            ->first();

        if (! $driver) {
            return back()->with(
                'error',
                'Driver မတွေ့ရှိပါ။'
            );
        }

        if ($driver->status !== 'pending') {
            return back()->with(
                'error',
                'Pending Driver ကိုသာ Reject လုပ်နိုင်ပါသည်။'
            );
        }

        DB::table('drivers')
            ->where('id', $id)
            ->update([
                'status'     => 'rejected',
                'is_online'  => false,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Driver ကို Reject လုပ်ပြီးပါပြီ။'
        );
    }

    /**
     * Suspend Driver
     */
    public function suspend($id)
    {
        $driver = DB::table('drivers')
            ->where('id', $id)
            ->first();

        if (! $driver) {
            return back()->with(
                'error',
                'Driver မတွေ့ရှိပါ။'
            );
        }

        if ($driver->status !== 'approved') {
            return back()->with(
                'error',
                'Approved Driver ကိုသာ Suspend လုပ်နိုင်ပါသည်။'
            );
        }

        DB::table('drivers')
            ->where('id', $id)
            ->update([
                'status'     => 'suspended',

                // Suspend ဖြစ်သွားရင် Online မဖြစ်နိုင်
                'is_online'  => false,

                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Driver ကို ယာယီ Suspend လုပ်ပြီးပါပြီ။'
        );
    }

    /**
     * Unsuspend Driver
     */
    public function unsuspend($id)
    {
        $driver = DB::table('drivers')
            ->where('id', $id)
            ->first();

        if (! $driver) {
            return back()->with(
                'error',
                'Driver မတွေ့ရှိပါ။'
            );
        }

        if ($driver->status !== 'suspended') {
            return back()->with(
                'error',
                'Suspended Driver ကိုသာ Unsuspend လုပ်နိုင်ပါသည်။'
            );
        }

        DB::table('drivers')
            ->where('id', $id)
            ->update([
                'status'     => 'approved',

                // ပြန် Approve ဖြစ်ပေမယ့် အလိုအလျောက် Online မဖြစ်စေ
                'is_online'  => false,

                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Driver ကို အောင်မြင်စွာ Unsuspend လုပ်ပြီးပါပြီ။'
        );
    }
}
