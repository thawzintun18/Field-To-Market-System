<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DriverShipmentController extends Controller
{
    
/**
 * All Assigned Shipments
 */
    public function index(Request $request)
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {
            abort(403, 'Driver account မတွေ့ရှိပါ။');
        }

        $query = DB::table('shipments')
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
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'crops.name as crop_name'
            );

        // Status Filter
        if ($request->status) {

            $query->where(
                'shipments.status',
                $request->status
            );

        }

        $shipments = $query
            ->orderByDesc('shipments.id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'driver.shipment.list',
            compact(
                'shipments',
                'driver'
            )
        );
    }

    /**
     * Shipment Detail
     */
    public function show($id)
    {
        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {
            abort(403, 'Driver account မတွေ့ရှိပါ။');
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        | Driver ID ကို Where Condition ထဲထည့်ထားခြင်း
        |--------------------------------------------------------------------------
        */

        $shipment = DB::table('shipments')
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
            ->where('shipments.id', $id)
            ->where('shipments.driver_id', $driver->id)
            ->select(
                'shipments.*',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'crops.name as crop_name'
            )
            ->first();

        if (! $shipment) {

            return redirect()
                ->route('driver#shipment#list')
                ->with(
                    'error',
                    'ဤ Shipment ကို ကြည့်ရှုခွင့်မရှိပါ။'
                );

        }

        return view(
            'driver.shipment.detail',
            compact(
                'shipment',
                'driver'
            )
        );
    }

    /**
     * Update Shipment Status
     */
    public function updateStatus(
        Request $request,
        $id
    ) {

        /*
    |--------------------------------------------------------------------------
    | Validate Status
    |--------------------------------------------------------------------------
    */

        $request->validate([
            'status' => 'required|in:shipped,inTransit',
        ]);

        /*
    |--------------------------------------------------------------------------
    | Get Driver
    |--------------------------------------------------------------------------
    */

        $driver = DB::table('drivers')
            ->where('user_id', Auth::id())
            ->first();

        if (! $driver) {

            abort(
                403,
                'Driver account မတွေ့ရှိပါ။'
            );

        }

        /*
    |--------------------------------------------------------------------------
    | Get Driver's Shipment Only
    |--------------------------------------------------------------------------
    */

        $shipment = DB::table('shipments')
            ->where('id', $id)
            ->where('driver_id', $driver->id)
            ->first();

        if (! $shipment) {

            return back()->with(
                'error',
                'ဤ Shipment ကို Update လုပ်ခွင့်မရှိပါ။'
            );

        }

        /*
    |--------------------------------------------------------------------------
    | Status Transition
    |--------------------------------------------------------------------------
    |
    | Driver can only:
    |
    | pending   → shipped
    | shipped   → inTransit
    |
    | Driver CANNOT:
    |
    | inTransit → delivered
    |
    */

        $allowedTransitions = [

            'pending'   => [
                'shipped',
            ],

            'shipped'   => [
                'inTransit',
            ],

            'inTransit' => [],

            'delivered' => [],

            'cancelled' => [],

        ];

        $currentStatus = $shipment->status;

        $newStatus = $request->status;

        /*
    |--------------------------------------------------------------------------
    | Check Transition
    |--------------------------------------------------------------------------
    */

        if (
            ! isset($allowedTransitions[$currentStatus]) ||
            ! in_array(
                $newStatus,
                $allowedTransitions[$currentStatus]
            )
        ) {

            return back()->with(
                'error',
                'ဤ Shipment Status ကို ပြောင်းလဲ၍မရပါ။'
            );

        }

        /*
    |--------------------------------------------------------------------------
    | Update Shipment Status
    |--------------------------------------------------------------------------
    */

        DB::table('shipments')
            ->where('id', $shipment->id)
            ->update([
                'status'     => $newStatus,
                'updated_at' => now(),
            ]);

        /*
    |--------------------------------------------------------------------------
    | Update Order Shipment Status
    |--------------------------------------------------------------------------
    |
    | order_shipments မှာ inTransit မရှိတဲ့အတွက်
    | shipped အထိပဲ sync လုပ်မယ်။
    |
    */

        if ($newStatus === 'shipped') {

            DB::table('order_shipments')
                ->where('shipment_id', $shipment->id)
                ->update([
                    'status'     => 'shipped',
                    'updated_at' => now(),
                ]);

        }

        return back()->with(
            'success',
            'Shipment Status ကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။'
        );
    }

}
