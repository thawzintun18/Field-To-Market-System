<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DriverDeliveryController extends Controller
{
    // history

    public function history()
    {
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->select('id')
            ->first();

        if (! $driver) {
            abort(403);
        }

        $histories = DB::table('shipments')
            ->join(
                'buyer_orders',
                'shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->join(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->join(
                'users',
                'buyer_orders.buyer_id',
                '=',
                'users.id'
            )
            ->where('shipments.driver_id', $driver->id)
            ->where('shipments.status', 'delivered')
            ->select(
                'shipments.id as shipment_id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.delivery_fee_status',
                'shipments.created_at',

                'buyer_orders.id as buyer_order_id',
                'buyer_orders.unit',
                'buyer_orders.needed_by_date',

                'crops.name as crop_name',

                'users.name as buyer_name'
            )
            ->orderByDesc('shipments.updated_at')
            ->get();

        return view(
            'driver.delivery.history',
            compact('histories')
        );
    }
}
