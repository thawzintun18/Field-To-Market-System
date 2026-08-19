<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class BuyerShipmentController extends Controller
{
    public function shipmentList()
    {
        $buyerId = Buyer::where(
            'user_id',
            Auth::id()
        )->value('id');

        $shipments = Shipment::leftJoin(
            'buyer_orders',
            'shipments.buyer_order_id',
            '=',
            'buyer_orders.id'
        )
            ->leftJoin(
                'drivers',
                'shipments.driver_id',
                '=',
                'drivers.id'
            )
            ->leftJoin(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where(
                'buyer_orders.buyer_id',
                $buyerId
            )
            ->select(
                // Shipment
                'shipments.id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.status',
                'shipments.created_at',

                // Buyer Order
                'buyer_orders.quantity_required',
                'buyer_orders.unit',

                // Crop
                'crops.name as crop_name',

                // Driver User
                'users.name as driver_name',

                // Driver
                'drivers.phone as driver_phone',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number'
            )
            ->orderBy(
                'shipments.id',
                'desc'
            )
            ->paginate(10);

        return view(
            'buyer.shipment.list',
            compact('shipments')
        );
    }

    public function enToMmNumber($number)
    {
        $enNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mmNumbers = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($enNumbers, $mmNumbers, $number);
    }
}
