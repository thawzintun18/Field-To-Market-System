<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\BrokerPayment;
use App\Models\BrokerPaymentMethod;
use App\Models\BuyerOrder;
use App\Models\Buying_Station;
use App\Models\Invoice;
use App\Models\Purchase_Request;
use App\Models\PurchasePayment;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentRejectionHistory;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrokerController extends Controller
{
    //accountList
    public function accountList()
    {

        $accountList = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->leftJoin('user__roles', 'users.id', 'user__roles.user_id')
            ->where('user__roles.role_id', 2)
            ->select(
                'buying__stations.id as station_id',
                'buying__stations.owner_user_id',
                'users.name',
                'users.email',
                'users.phone',
                'users.profile',
                'buying__stations.station_name',
                'buying__stations.license_no',
                'buying__stations.status',
            )
            ->get()
            ->map(function ($item) {
                $item->phone = $this->enToMmNumber($item->phone);

                return $item;
            });

        // dd($accountList->toarray());

        return view('admin.broker.accountList', compact('accountList'));
    }

    //accountDetail
    public function accountDetail($user_id)
    {

        $accountDetail = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->leftJoin('user__roles', 'users.id', 'user__roles.user_id')
            ->where('user__roles.role_id', 2)
            ->where('buying__stations.owner_user_id', $user_id)
            ->select(
                'buying__stations.id as station_id',
                'buying__stations.owner_user_id',
                'users.name',
                'users.email',
                'users.phone',
                'users.profile as profile_image',
                'buying__stations.station_name',
                'buying__stations.license_no',
                'buying__stations.status',
                'buying__stations.address',
                'buying__stations.state_region',
                'buying__stations.township',
                'buying__stations.latitude',
                'buying__stations.longitude',
            )
            ->get()
            ->map(function ($item) {
                $item->phone       = $this->enToMmNumber($item->phone);
                $item->latitudeMM  = $this->enToMmNumber($item->latitude);
                $item->longitudeMM = $this->enToMmNumber($item->longitude);

                return $item;
            });

        // dd($accountDetail->toarray());

        return view('admin.broker.accountDetail', compact('accountDetail'));

    }

    //paymentMethod
    public function paymentMethod($user_id)
    {

        $brokerPayment = BrokerPaymentMethod::leftJoin('buying__stations', 'broker_payment_methods.broker_id', 'buying__stations.id')
            ->where('buying__stations.owner_user_id', $user_id)
            ->select('buying__stations.station_name', 'broker_payment_methods.id', 'broker_payment_methods.method_type', 'broker_payment_methods.account_name', 'broker_payment_methods.account_number', 'broker_payment_methods.status')
            ->get()
            ->map(function ($item) {
                $item->account_number = $this->enToMmNumber($item->account_number);
                return $item;
            });

        return view('admin.broker.paymentMethod', compact('brokerPayment'));

    }

    //select
    public function select(Request $request)
    {

        $buyingStation = Buying_Station::findOrFail($request->id);

        $buyingStation->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'အ၀ယ်ဒိုင်အကောင့်အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    public function paymentSelect(Request $request)
    {

        $buyingStation = BrokerPaymentMethod::findOrFail($request->id);

        $buyingStation->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ငွေလက်ခံအကောင့်အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    // purchaseRequestList
    public function purchaseRequestList($user_id, $broker_id)
    {

        $purchaseRequests = Purchase_Request::leftJoin(
            'farmer__crops',
            'purchase__requests.farmer_crop_id',
            '=',
            'farmer__crops.id'
        )
            ->leftJoin(
                'farmers',
                'farmer__crops.farmer_id',
                '=',
                'farmers.id'
            )
            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'users',
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'buying__stations',
                'buying__stations.id',
                '=',
                'purchase__requests.broker_id'
            )
            ->where('purchase__requests.broker_id', $broker_id)
            ->select(
                'users.name as farmer_name',
                'buying__stations.station_name',
                'crops.name as crop_name',
                'farmer__crops.id as farmer_crop_id',
                'purchase__requests.id',
                'purchase__requests.status',
                'purchase__requests.offered_price',
                'purchase__requests.requested_quantity',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->orderByDesc('purchase__requests.created_at')
            ->get()
            ->map(function ($item) {
                $item->offered_price      = $this->enToMmNumber($item->offered_price);
                $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
                return $item;
            });

        // dd($purchaseRequests->toarray());

        return view('admin.broker.purchaseRequestList', compact('purchaseRequests', 'user_id', 'broker_id'));

    }

    //purchaseList
    public function purchaseList($user_id, $broker_id)
    {

        $purchaseList = Purchase_Request::leftJoin(
            'farmer__crops',
            'purchase__requests.farmer_crop_id',
            '=',
            'farmer__crops.id'
        )
            ->leftJoin(
                'farmers',
                'farmer__crops.farmer_id',
                '=',
                'farmers.id'
            )
            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'users',
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'purchases',
                'purchase__requests.id',
                '=',
                'purchases.purchase_request_id'
            )
            ->leftJoin(
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'quality__checks',
                'purchases.id',
                '=',
                'quality__checks.purchase_id'
            )
            ->leftJoin(
                'quality__grades',
                'quality__checks.assigned_grade_id',
                '=',
                'quality__grades.id'
            )
            ->where('buying__stations.owner_user_id', $user_id)
            ->whereNotNull('purchases.id')
            ->select(
                'users.name as farmer_name',
                'buying__stations.station_name',
                'crops.id as crop_id',
                'crops.name as crop_name',
                'purchases.id as purchase_id',
                'purchases.net_weight',
                'purchases.total_amount',
                'purchases.purchased_at',
                'purchases.total_gross_weight',
                'purchases.total_deduction',
                'purchases.price_per_unit',
                'quality__grades.grade_name',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->orderByDesc('purchases.created_at')
            ->get()
            ->map(function ($item) {
                $item->net_weight         = $this->enToMmNumber(number_format($item->net_weight, 0));
                $item->total_amount       = $this->enToMmNumber(number_format($item->total_amount, 0));
                $item->total_gross_weight = $this->enToMmNumber(number_format($item->total_gross_weight, 0));
                $item->total_deduction    = $this->enToMmNumber(number_format($item->total_deduction, 0));
                $item->price_per_unit     = $this->enToMmNumber(number_format($item->price_per_unit, 0));
                $item->purchased_at       = $this->enToMmNumber(Carbon::parse($item->purchased_at)->format('d-m-Y'));

                return $item;
            });

        // dd($purchaseList->toarray());

        return view('admin.broker.purchaseList', compact('purchaseList', 'user_id', 'broker_id'));

    }

    //farmerPayment
    public function farmerPaymentList($user_id, $broker_id, $purchase_id)
    {

        $paymentList = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'purchase__requests',
                'purchase__requests.id',
                '=',
                'purchases.purchase_request_id'
            )
            ->leftJoin(
                'farmer__crops',
                'purchase__requests.farmer_crop_id',
                '=',
                'farmer__crops.id'
            )
            ->leftJoin(
                'farmers',
                'farmer__crops.farmer_id',
                '=',
                'farmers.id'
            )
            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'users',
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'farmer_payment_methods',
                'purchase_payments.farmer_payment_method_id',
                '=',
                'farmer_payment_methods.id'
            )
            ->where('purchase_payments.purchase_id', $purchase_id)
            ->select(
                'farmer_payment_methods.method_type',
                'users.name as farmer_name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'crops.name as crop_name',
                'purchases.total_amount',
                'purchase_payments.paid_amount',
                'purchase_payments.sender_name',
                'purchase_payments.sender_account_number',
                'purchase_payments.payment_image',
                'purchase_payments.payment_date',
                'purchase_payments.status'
            )
            ->get()
            ->map(function ($item) {

                $item->sender_account_number = $this->enToMmNumber(
                    $item->sender_account_number
                );

                $item->farm_size_acre = $this->enToMmNumber(
                    number_format((float) $item->farm_size_acre, 0)
                );

                $item->total_amountMM = $this->enToMmNumber(
                    $item->total_amount
                );

                $item->paid_amountMM = $this->enToMmNumber(
                    number_format((float) $item->paid_amount, 0)
                );

                $item->payment_date = $this->enToMmNumber(
                    Carbon::parse($item->payment_date)->format('d-m-Y')
                );

                return $item;
            });

        // ==========================================
        // Total Paid
        // ==========================================

        $totalPaid = PurchasePayment::where(
            'purchase_id',
            $purchase_id
        )->sum('paid_amount');

        // ==========================================
        // Total Amount
        // ==========================================

        $totalAmount = $paymentList->first()->total_amount ?? 0;

        // ==========================================
        // Remaining Amount
        // ==========================================

        $remainingAmount = $totalAmount - $totalPaid;

        // ==========================================
        // Myanmar Number
        // ==========================================

        $totalAmountMM = $this->enToMmNumber(number_format((float) $totalAmount, 0));

        $totalPaidMM = $this->enToMmNumber(number_format((float) $totalPaid, 0));

        $remainingAmountMM = $this->enToMmNumber(number_format((float) $remainingAmount, 0));

        return view('admin.broker.farmerPayment', compact('user_id', 'broker_id', 'purchase_id', 'paymentList', 'totalAmountMM', 'totalPaidMM', 'remainingAmountMM'));

    }

    //warehouseList
    public function warehouseList($user_id, $broker_id)
    {

        $warehouseList = Warehouse::leftJoin('buying__stations', 'warehouses.buying_station_id', 'buying__stations.id')
            ->where('warehouses.buying_station_id', $broker_id)
            ->select(
                'buying__stations.station_name',
                'warehouses.id',
                'warehouses.name',
                'warehouses.location',
                'warehouses.city',
                'warehouses.capacity'
            )
            ->orderByDesc('warehouses.created_at')
            ->get()
            ->map(function ($item) {
                $item->capacity = $this->enToMmNumber(number_format($item->capacity, 0));

                return $item;
            });

        // dd($warehouseList->toarray());

        return view('admin.broker.warehouseList', compact('warehouseList', 'user_id', 'broker_id'));

    }

    // buyerOrderList
    public function buyerOrderList($user_id, $broker_id)
    {

        $buyerOrders = BuyerOrder::leftJoin(
            'buyers',
            'buyer_orders.buyer_id',
            '=',
            'buyers.id'
        )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('buying__stations.owner_user_id', $user_id)
            ->select(
                'buying__stations.station_name as broker_name',
                'buyer_orders.id as buyer_order_id',
                'buyers.business_name',
                'crops.name as crop_name',
                'buyer_orders.quality_requirement',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.needed_by_date'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->get()
            ->map(function ($item) {

                $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required, 0));
                $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range, 0));
                $item->needed_by_date       = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));
                return $item;
            });

        // dd($buyerOrders[0]->buyer_order_id);

        return view('admin.broker.buyerOrderList', compact('buyerOrders', 'user_id', 'broker_id'));

    }

    public function buyerOrderDetail($user_id, $broker_id, $buyer_order_id)
    {
        $buyerOrder = BuyerOrder::leftJoin(
            'buyers',
            'buyer_orders.buyer_id',
            '=',
            'buyers.id'
        )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('buyer_orders.id', $buyer_order_id)
            ->where('buying__stations.owner_user_id', $user_id)
            ->select(
                'buying__stations.station_name as broker_name',

                'buyer_orders.id as buyer_order_id',

                // Buyer
                'buyers.id as buyer_id',
                'buyers.business_name',
                'buyers.license_no',
                'buyers.phone',
                'buyers.address as buyer_address',
                'buyers.township as buyer_township',
                'buyers.state_region as buyer_state_region',

                // Crop
                'crops.name as crop_name',

                // Order
                'buyer_orders.quality_requirement',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',

                // Delivery Location
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.latitude',
                'buyer_orders.longitude',

                'buyer_orders.needed_by_date',
                'buyer_orders.created_at'
            )
            ->firstOrFail();

        // Number formatting
        $buyerOrder->quantity_required = $this->enToMmNumber(
            number_format($buyerOrder->quantity_required, 0)
        );

        $buyerOrder->expected_price_range = $this->enToMmNumber(
            number_format($buyerOrder->expected_price_range, 0)
        );

        return view(
            'admin.broker.buyerOrderDetail',
            compact(
                'buyerOrder',
                'user_id',
                'broker_id'
            )
        );
    }

    public function brokerShipmentList($user_id, $broker_id)
    {
        $shipments = Shipment::leftJoin(
            'buyer_orders',
            'shipments.buyer_order_id',
            '=',
            'buyer_orders.id'
        )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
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
            ->where(
                'buying__stations.owner_user_id',
                $user_id
            )
            ->where(
                'buying__stations.id',
                $broker_id
            )
            ->select(

                'shipments.id as shipment_id',

                // Buyer Order
                'buyer_orders.id as buyer_order_id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',

                // Buyer
                'buyers.business_name',

                // Crop
                'crops.name as crop_name',

                // Driver
                'users.name as driver_name',
                'drivers.id as driver_id',
                'drivers.phone as driver_phone',
                'drivers.vehicle_number',
                'drivers.vehicle_type',

                // Shipment
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.delivery_fee_status',
                'shipments.status',
                'shipments.rejection_reason',
                'shipments.created_at'

            )
            ->orderByDesc('shipments.created_at')
            ->get();
            // ->map(function ($item) {

            //     $item->quantity_shipped = $this->enToMmNumber(
            //         number_format($item->quantity_shipped, 2)
            //     );

            //     $item->distance_km = $this->enToMmNumber(
            //         number_format($item->distance_km, 2)
            //     );

            //     $item->delivery_fee = $this->enToMmNumber(
            //         number_format($item->delivery_fee, 2)
            //     );

            //     return $item;
            // });
            // dd($shipments[0]->unit);

        return view(
            'admin.broker.shipmentList',
            compact(
                'shipments',
                'user_id',
                'broker_id'
            )
        );
    }

    public function brokerShipmentDetail($user_id, $broker_id, $shipment_id)
    {
        // =====================================================
        // SHIPMENT DETAIL
        // =====================================================

        $shipment = Shipment::leftJoin(
            'buyer_orders',
            'shipments.buyer_order_id',
            '=',
            'buyer_orders.id'
        )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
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
            ->where('shipments.id', $shipment_id)
            ->where('buying__stations.id', $broker_id)
            ->where('buying__stations.owner_user_id', $user_id)
            ->select(

                // Shipment
                'shipments.id as shipment_id',
                'shipments.buyer_order_id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.delivery_fee_status',
                'shipments.status',
                'shipments.rejection_reason',
                'shipments.created_at',

                // Buyer Order
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'buyer_orders.address as delivery_address',
                'buyer_orders.township as delivery_township',
                'buyer_orders.state_region as delivery_state_region',
                'buyer_orders.latitude as delivery_latitude',
                'buyer_orders.longitude as delivery_longitude',
                'buyer_orders.needed_by_date',

                // Buyer
                'buyers.id as buyer_id',
                'buyers.business_name',
                'buyers.license_no',
                'buyers.phone as buyer_phone',

                // Crop
                'crops.name as crop_name',

                // Broker
                'buying__stations.station_name as broker_name',

                // Driver
                'drivers.id as driver_id',
                'users.name as driver_name',
                'drivers.phone as driver_phone',
                'drivers.vehicle_number',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.load_capacity',
                'drivers.fuel_type',
                'drivers.fuel_consumption'

            )
            ->firstOrFail();


        // =====================================================
        // FORMAT NUMBERS
        // =====================================================

        // $shipment->quantity_shipped = $this->enToMmNumber(
        //     number_format($shipment->quantity_shipped ?? 0, 0)
        // );

        // $shipment->quantity_required = $this->enToMmNumber(
        //     number_format($shipment->quantity_required ?? 0, 0)
        // );

        // $shipment->distance_km = $this->enToMmNumber(
        //     number_format($shipment->distance_km ?? 0, 2)
        // );

        // $shipment->delivery_fee = $this->enToMmNumber(
        //     number_format($shipment->delivery_fee ?? 0, 0)
        // );


        // =====================================================
        // SHIPMENT ITEMS
        // =====================================================

        $shipmentItems = ShipmentItem::leftJoin(
            'batches',
            'shipment_items.batch_id',
            '=',
            'batches.id'
        )
            ->leftJoin(
                'warehouses',
                'shipment_items.warehouse_id',
                '=',
                'warehouses.id'
            )
            ->where(
                'shipment_items.shipment_id',
                $shipment_id
            )
            ->select(

                'shipment_items.id',

                'shipment_items.quantity',
                'shipment_items.unit',

                'shipment_items.batch_id',
                'batches.batch_code',

                'shipment_items.warehouse_id',
                'warehouses.name as warehouse_name'

            )
            ->get()
            ->map(function ($item) {

                $item->quantity = $this->enToMmNumber(
                    number_format($item->quantity, 0)
                );

                return $item;
            });


        // =====================================================
        // REJECTION HISTORY
        // =====================================================

        $rejectionHistories = ShipmentRejectionHistory::leftJoin(
            'drivers',
            'shipment_rejection_histories.driver_id',
            '=',
            'drivers.id'
        )
            ->leftJoin(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->where(
                'shipment_rejection_histories.shipment_id',
                $shipment_id
            )
            ->select(

                'shipment_rejection_histories.id',

                'shipment_rejection_histories.reason',
                'shipment_rejection_histories.created_at',

                'users.name as driver_name',

                'drivers.vehicle_number'

            )
            ->orderByDesc(
                'shipment_rejection_histories.created_at'
            )
            ->get();


        return view(
            'admin.broker.shipmentDetail',
            compact(
                'shipment',
                'shipmentItems',
                'rejectionHistories',
                'user_id',
                'broker_id'
            )
        );
    }

    //batchList
    public function batchList($user_id, $broker_id, $warehouse_id)
    {

        $batchList = Batch::leftJoin(
            'warehouses',
            'batches.warehouse_id',
            '=',
            'warehouses.id'
        )
            ->leftJoin(
                'buying__stations',
                'warehouses.buying_station_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'crops',
                'batches.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'quality__grades',
                'batches.grade_id',
                '=',
                'quality__grades.id'
            )
            ->where('buying__stations.owner_user_id', $user_id)
            ->where('warehouses.id', $warehouse_id)
            ->select(
                'buying__stations.station_name',
                'warehouses.name as warehouse_name',
                'batches.id',
                'batches.batch_code',
                'batches.total_quantity',
                'batches.unit',
                'crops.name as crop_name',
                'quality__grades.grade_name'
            )
            ->orderByDesc('batches.created_at')
            ->get()
            ->map(function ($item) {

                $item->total_quantity = $this->enToMmNumber(number_format($item->total_quantity, 0));

                return $item;
            });

        return view('admin.broker.batchList', compact('batchList', 'user_id', 'broker_id', 'warehouse_id'));

    }

    //batchPurchaseList
    public function batchPurchaseList($user_id, $broker_id, $warehouse_id, $batch_id)
    {

        $batchPurchaseList = BatchItem::leftJoin(
            'purchases',
            'batch_items.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'farmer__crops',
                'purchases.farmer_crops_id',
                '=',
                'farmer__crops.id'
            )
            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'quality__checks',
                'purchases.id',
                '=',
                'quality__checks.purchase_id'
            )
            ->leftJoin(
                'quality__grades',
                'quality__checks.assigned_grade_id',
                '=',
                'quality__grades.id'
            )
            ->leftJoin(
                'batches',
                'batch_items.batch_id',
                '=',
                'batches.id'
            )
            ->leftJoin(
                'warehouses',
                'batches.warehouse_id',
                '=',
                'warehouses.id'
            )
            ->leftJoin(
                'buying__stations',
                'warehouses.buying_station_id',
                '=',
                'buying__stations.id'
            )
            ->where('batch_items.batch_id', $batch_id)
            ->where('buying__stations.owner_user_id', $user_id)
            ->select(
                'purchases.id as purchase_id',
                'purchases.purchased_at',
                'crops.name as crop_name',
                'quality__grades.grade_name',
                'purchases.net_weight',
                'batches.unit',
                'batches.batch_code'
            )
            ->orderByDesc('purchases.purchased_at')
            ->get()
            ->map(function ($item) {
                $item->purchased_at = $this->enToMmNumber(Carbon::parse($item->purchased_at)->format('d-m-Y'));
                $item->net_weight   = $this->enToMmNumber(number_format($item->net_weight, 0));

                return $item;
            });

        // dd($batchPurchaseList->toarray());

        return view('admin.broker.batchPurchaseList', compact('batchPurchaseList', 'user_id', 'broker_id', 'warehouse_id'));

    }

    // invoiceList
    public function invoiceList($user_id, $broker_id, $buyer_order_id)
    {

        $invoiceList = Invoice::leftJoin(
            'buyer_orders',
            'invoices.buyer_order_id',
            '=',
            'buyer_orders.id'
        )
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('invoices.buyer_order_id', $buyer_order_id)
            ->select(
                'crops.name as crop_name',
                'buyers.business_name',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'buyer_orders.needed_by_date',
                'invoices.id',
                'invoices.invoice_no',
                'invoices.unit_price',
                'invoices.total_amount',
                'invoices.status',
                'invoices.issued_at'
            )
            ->orderByDesc('invoices.created_at')
            ->get()
            ->map(function ($item) {
                $item->unit_price        = $this->enToMmNumber(number_format($item->unit_price, 0));
                $item->total_amount      = $this->enToMmNumber(number_format($item->total_amount, 0));
                $item->quantity_required = $this->enToMmNumber(number_format($item->quantity_required, 0));
                $item->issued_at         = $this->enToMmNumber(Carbon::parse($item->issued_at)->format('d-m-Y'));
                $item->needed_by_date    = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));
                return $item;
            });

        // dd($invoiceList->toarray());

        return view('admin.broker.invoiceList', compact('invoiceList', 'user_id', 'broker_id', 'buyer_order_id'));

    }

    //brokerPaymentList
    public function brokerPaymentList($user_id, $broker_id, $invoice_id)
    {

        $brokerPaymentList = BrokerPayment::leftJoin(
            'broker_payment_methods',
            'broker_payments.broker_payment_method_id',
            '=',
            'broker_payment_methods.id'
        )
            ->leftJoin(
                'invoices',
                'broker_payments.invoice_id',
                '=',
                'invoices.id'
            )
            ->leftJoin(
                'buyer_orders',
                'invoices.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('broker_payments.invoice_id', $invoice_id)
            ->select(
                'broker_payment_methods.method_type',
                'buyers.business_name',
                'crops.name as crop_name',
                'broker_payments.amount',
                'broker_payments.receipt_image',
                'broker_payments.paid_at',
                'broker_payments.account_name',
                'broker_payments.account_number'
            )
            ->orderBy('broker_payments.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->account_number = $this->enToMmNumber(number_format($item->account_number, 0));
                $item->amount         = $this->enToMmNumber(number_format($item->amount, 0));
                $item->paid_at        = $this->enToMmNumber(
                    Carbon::parse($item->paid_at)->format('d-m-Y')
                );

                return $item;
            });

        $invoice = Invoice::findOrFail($invoice_id);

        $totalPaid = BrokerPayment::where('invoice_id', $invoice_id)
            ->sum('amount');

        $remainAmount = max(
            0,
            $invoice->total_amount - $totalPaid
        );

        $totalPaidMm = $this->enToMmNumber(
            number_format($totalPaid, 0)
        );

        $remainAmountMm = $this->enToMmNumber(
            number_format($remainAmount, 0)
        );

        $invoiceTotalMm = $this->enToMmNumber(
            number_format($invoice->total_amount, 0)
        );

        $buyer_order_id = Invoice::where('id', $invoice_id)->value('buyer_order_id');

        return view('admin.broker.brokerPaymentList', compact('brokerPaymentList',
            'invoice',
            'totalPaid',
            'remainAmount',
            'totalPaidMm',
            'remainAmountMm',
            'invoiceTotalMm',
            'user_id',
            'broker_id',
            'buyer_order_id'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
