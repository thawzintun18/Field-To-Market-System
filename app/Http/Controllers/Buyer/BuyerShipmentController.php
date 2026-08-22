<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
// use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BuyerShipmentController extends Controller
{
    /**
     * Buyer Shipment List
     */
    public function shipmentList()
    {
        $buyerId = Buyer::where(
            'user_id',
            Auth::id()
        )->value('id');

        $shipments = DB::table('order_shipments')
            ->join(
                'buyer_orders',
                'order_shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->join(
                'shipments',
                'order_shipments.shipment_id',
                '=',
                'shipments.id'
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
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select(
                'order_shipments.id as order_shipment_id',
                'order_shipments.quantity_allocated',
                'order_shipments.status as order_shipment_status',

                'shipments.id as shipment_id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.delivery_fee_status',
                'shipments.status as shipment_status',

                'buyer_orders.id as buyer_order_id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.needed_by_date',

                'crops.name as crop_name',

                'users.name as driver_name',
                'drivers.phone as driver_phone',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model'
            )
            ->orderByDesc('order_shipments.created_at')
            ->get();

        return view('buyer.shipment.list', compact('shipments'));
    }

    /**
     * Buyer Shipment Detail
     */
    public function shipmentDetail($id)
    {
        $buyerId = Buyer::where(
            'user_id',
            Auth::id()
        )->value('id');

        $shipment = DB::table('order_shipments')
            ->join(
                'buyer_orders',
                'order_shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->join(
                'shipments',
                'order_shipments.shipment_id',
                '=',
                'shipments.id'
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
            ->where('order_shipments.id', $id)
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select(
                'order_shipments.id as order_shipment_id',
                'order_shipments.quantity_allocated',
                'order_shipments.status as order_shipment_status',

                'shipments.id as shipment_id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.delivery_fee_status',
                'shipments.status as shipment_status',

                'buyer_orders.id as buyer_order_id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.needed_by_date',

                'crops.name as crop_name',

                'users.name as driver_name',
                'drivers.phone as driver_phone',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.license_number'
            )
            ->first();

        if (! $shipment) {
            abort(404);
        }

        /**
         * Shipment Items
         */
        $shipmentItems = DB::table('shipment_items')
            ->join(
                'batches',
                'shipment_items.batch_id',
                '=',
                'batches.id'
            )
            ->join(
                'warehouses',
                'shipment_items.warehouse_id',
                '=',
                'warehouses.id'
            )
            ->where(
                'shipment_items.shipment_id',
                $shipment->shipment_id
            )
            ->select(
                'shipment_items.*',
                'batches.batch_code',
                'warehouses.name as warehouse_name'
            )
            ->get();

        return view(
            'buyer.shipment.detail',
            compact('shipment', 'shipmentItems')
        );
    }

    /**
     * Buyer Confirm Delivery
     */
    public function confirmDelivery($id)
    {
        $buyerId = Buyer::where(
            'user_id',
            Auth::id()
        )->value('id');

        /**
         * Find Order Shipment
         */
        $orderShipment = DB::table('order_shipments')
            ->join(
                'buyer_orders',
                'order_shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->join(
                'shipments',
                'order_shipments.shipment_id',
                '=',
                'shipments.id'
            )
            ->where('order_shipments.id', $id)
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select(
                'order_shipments.id',
                'order_shipments.status as order_shipment_status',
                'order_shipments.shipment_id',
                'shipments.status as shipment_status'
            )
            ->first();

        if (! $orderShipment) {
            return back()->with(
                'error',
                'Shipment ကို ရှာမတွေ့ပါ။'
            );
        }

        /**
         * Only In Transit shipment can be confirmed
         */
        if ($orderShipment->shipment_status !== 'inTransit') {
            return back()->with(
                'error',
                'လက်ရှိ Shipment Status သည် Delivery Confirm ပြုလုပ်ရန် မသင့်သေးပါ။'
            );
        }

        DB::beginTransaction();

        try {

            /**
             * Update shipments
             */
            DB::table('shipments')
                ->where('id', $orderShipment->shipment_id)
                ->update([
                    'status'     => 'delivered',
                    'updated_at' => now(),
                ]);

            /**
             * Update order_shipments
             */
            DB::table('order_shipments')
                ->where('id', $orderShipment->id)
                ->update([
                    'status'     => 'delivered',
                    'updated_at' => now(),
                ]);

            DB::commit();

            return redirect()
                ->route(
                    'shipments.detail',
                    $orderShipment->id
                )
                ->with(
                    'success',
                    'ပစ္စည်းလက်ခံရရှိကြောင်း အတည်ပြုပြီးပါပြီ။'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Delivery Confirm ပြုလုပ်ရာတွင် အမှားတစ်ခု ဖြစ်ပေါ်ခဲ့ပါသည်။'
            );
        }
    }

    public function enToMmNumber($number)
    {
        $enNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mmNumbers = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($enNumbers, $mmNumbers, $number);
    }
}
