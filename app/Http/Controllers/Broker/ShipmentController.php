<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BuyerOrder;
use App\Models\Buying_Station;
use App\Models\Driver;
use App\Models\DriverPaymentMethod;
use App\Models\FuelPrice;
use App\Models\OrderShipment;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
class ShipmentController extends Controller
{
    public function shipmentList()
    {
        $brokerId = Buying_Station::where(
            'owner_user_id',
            Auth::id()
        )->value('id');

        // dd($brokerId);

        $drivers = DB::table('drivers')
            ->join(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->where('drivers.status', 'approved')
            ->where('drivers.is_online', true)
            ->select(
                'drivers.id',
                'drivers.phone',
                'users.name'
            )
            ->get();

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
                'buyer_orders.broker_id',
                $brokerId
            )
            ->select(
                // 'shipments.*',
                'shipments.id',
                'shipments.buyer_order_id',
                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.status',
                'shipments.created_at',

                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',

                'crops.name as crop_name',

                'users.name as driver_name',

                'drivers.phone as driver_phone',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number'
            )
            ->latest('shipments.id')
            ->paginate(10);
        // dd($shipments->toarray());

        return view(
            'broker.shipment.list',
            compact('shipments', 'drivers')
        );
    }

    public function orderShipmentList()
    {
        $orderShipments = DB::table('order_shipments')
            ->join(
                'shipments',
                'order_shipments.shipment_id',
                '=',
                'shipments.id'
            )
            ->join(
                'buyer_orders',
                'order_shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->join(
                'drivers',
                'shipments.driver_id',
                '=',
                'drivers.id'
            )
            ->join(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->join(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('order_shipments.status', 'delivered')
            ->where('shipments.status', 'delivered')
            ->select(
                'order_shipments.id as order_shipment_id',
                'order_shipments.buyer_order_id',
                'order_shipments.shipment_id',
                'order_shipments.quantity_allocated',
                'order_shipments.status as order_shipment_status',

                'shipments.quantity_shipped',
                'shipments.distance_km',
                'shipments.from_location',
                'shipments.to_location',
                'shipments.delivery_fee',
                'shipments.status as shipment_status',
                'shipments.delivery_fee_status as shipment_delivery_fee_status',

                'buyer_orders.unit',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',

                'crops.name as crop_name',

                'drivers.id as driver_id',
                'drivers.phone as driver_phone',
                'drivers.vehicle_number',

                'users.name as driver_name'
            )
            ->orderByDesc('order_shipments.updated_at')
            ->get();
        // dd($orderShipments);

        return view(
            'broker.orderShipment.list',
            compact('orderShipments')
        );

    }

    // public function deliFreePayment($shipment_id)
    // {
    //     $shipment = Shipment::leftJoin(
    //         'buyer_orders',
    //         'shipments.buyer_order_id',
    //         '=',
    //         'buyer_orders.id'
    //     )
    //         ->leftJoin(
    //             'drivers',
    //             'shipments.driver_id',
    //             '=',
    //             'drivers.id'
    //         )
    //         ->leftJoin(
    //             'users',
    //             'drivers.user_id',
    //             '=',
    //             'users.id'
    //         )
    //         ->where('shipments.id', $shipment_id)
    //         ->select(
    //             'shipments.id as shipment_id',
    //             'shipments.delivery_fee',
    //             'shipments.quantity_shipped',
    //             'shipments.distance_km',
    //             'shipments.from_location',
    //             'shipments.to_location',
    //             'shipments.status',

    //             'buyer_orders.id as buyer_order_id',
    //             'buyer_orders.address',
    //             'buyer_orders.township',
    //             'buyer_orders.state_region',

    //             'users.name as driver_name',
    //             'drivers.phone as driver_phone',
    //             'drivers.vehicle_number'
    //         )
    //         ->firstOrFail();

    //     // Driver နဲ့သက်ဆိုင်တဲ့ Payment Methods
    //     $paymentMethods = Driver_Payment_Method::where(
    //         'driver_id',
    //         $shipment->driver_id
    //     )
    //         ->where('status', 'Approved')
    //         ->get();

    //     return view(
    //         'broker.orderShipment.deliveryFeePayment',
    //         compact('shipment', 'paymentMethods')
    //     );
    // }

    public function deliveryFeePage($id)
    {
        $shipment = DB::table('shipments')

            ->leftJoin(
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
                'users as driver_users',
                'drivers.user_id',
                '=',
                'driver_users.id'
            )

            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )

            ->select(
                'shipments.*',

                'buyer_orders.quantity_required',
                'buyer_orders.unit',

                'crops.name as crop_name',

                'drivers.phone as driver_phone',
                'drivers.vehicle_number',

                'driver_users.name as driver_name'
            )

            ->where('shipments.id', $id)

            ->first();
        if (! $shipment) {

            abort(
                404,
                'Shipment အချက်အလက်ကို ရှာမတွေ့ပါ။'
            );

        }
        if (! $shipment->driver_id) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'ဒီ Shipment အတွက် Driver သတ်မှတ်ထားခြင်း မရှိသေးပါ။'
                );

        }
        $paymentMethods = DB::table('driver_payment_methods')

            ->where(
                'driver_id',
                $shipment->driver_id
            )

            ->where(
                'status',
                'Approved'
            )

            ->orderBy(
                'method_type'
            )

            ->get();
        return view(
            'broker.orderShipment.deliveryFee',
            compact(
                'shipment',
                'paymentMethods'
            )
        );
    }

    public function storeDeliveryFeePayment(
        Request $request,
        $id
    ) {
        $shipment = DB::table('shipments')
            ->where('id', $id)
            ->first();

        if (! $shipment) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Shipment အချက်အလက်ကို ရှာမတွေ့ပါ။'
                );

        }
        if (
            $shipment->delivery_fee === null ||
            $shipment->delivery_fee <= 0
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'ဒီ Shipment အတွက် ပေးချေရမည့် ပို့ဆောင်ခ မရှိပါ။'
                );

        }

        $alreadyPaid = DB::table('shipment_payments')
            ->where(
                'shipment_id',
                $shipment->id
            )
            ->exists();

        if ($alreadyPaid) {

            return back()
                ->with(
                    'error',
                    'ဒီ Shipment အတွက် ပို့ဆောင်ခ ပေးချေပြီးသား ဖြစ်ပါသည်။'
                );

        }

        $validated = $request->validate(

            [

                'payment_method_id' => [
                    'required',
                    'integer',
                    'exists:driver_payment_methods,id',
                ],

                'account_name'      => [
                    'required',
                    'string',
                    'max:255',
                ],

                'account_number'    => [
                    'required',
                    'string',
                    'max:100',
                ],

                'image'             => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],

            ],

            [

                'payment_method_id.required' =>
                'ငွေလက်ခံမည့် ငွေပေးချေမှုနည်းလမ်းကို ရွေးချယ်ပေးပါ။',

                'payment_method_id.exists'   =>
                'ရွေးချယ်ထားသော ငွေပေးချေမှုနည်းလမ်း မမှန်ကန်ပါ။',

                'account_name.required'      =>
                'ငွေလွှဲသူအမည်ကို ထည့်သွင်းပေးပါ။',

                'account_name.max'           =>
                'ငွေလွှဲသူအမည်သည် စာလုံးရေ ၂၅၅ ထက် မပိုရပါ။',

                'account_number.required'    =>
                'ငွေလွှဲသူ Account Number ကို ထည့်သွင်းပေးပါ။',

                'account_number.max'         =>
                'Account Number သည် စာလုံးရေ ၁၀၀ ထက် မပိုရပါ။',

                'image.required'             =>
                'ငွေလွှဲပြေစာပုံကို တင်ပေးပါ။',

                'image.image'                =>
                'တင်ထားသောဖိုင်သည် ပုံဖိုင်ဖြစ်ရပါမည်။',

                'image.mimes'                =>
                'ငွေလွှဲပြေစာသည် JPG, JPEG, PNG သို့မဟုတ် WEBP ဖိုင်ဖြစ်ရပါမည်။',

                'image.max'                  =>
                'ငွေလွှဲပြေစာပုံသည် 5MB ထက် မပိုရပါ။',

            ]

        );

        $paymentMethod = DB::table('driver_payment_methods')

            ->where(
                'id',
                $validated['payment_method_id']
            )

            ->where(
                'driver_id',
                $shipment->driver_id
            )

            ->where(
                'status',
                'active'
            )

            ->first();

        if (! $paymentMethod) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'ရွေးချယ်ထားသော ငွေလက်ခံအကောင့်သည် ဒီ Driver နှင့် မသက်ဆိုင်ပါ။'
                );

        }

        $imagePath = null;
        if ($request->hasFile('image')) {

            $imagePath = $request
                ->file('image')
                ->store(
                    'shipment-payments',
                    'public'
                );

        }
        DB::table('shipment_payments')
            ->insert([

                'shipment_id'    => $shipment->id,
                // Shipment ထဲကတွက်ပြီးသား Delivery Fee
                'amount'         => $shipment->delivery_fee,
                // Driver Payment Method
                'payment_method' =>
                $paymentMethod->method_type,
                // ငွေလွှဲသူ
                'account_name'   =>
                $validated['account_name'],
                'account_number' =>
                $validated['account_number'],
                'image'          =>
                $imagePath,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

        // Shipment Payment Status ပြောင်း
        DB::table('shipments')
            ->where('id', $shipment->id)
            ->update([

                'delivery_fee_status' => 'paid',

                'updated_at'          => now(),

            ]);

        return redirect()
            ->route(
                'broker#shipment#detail',
                $shipment->id
            )
            ->with(
                'success',
                'ပို့ဆောင်ခ ပေးချေမှုကို အောင်မြင်စွာ တင်သွင်းပြီးပါပြီ။'
            );
    }

    public function driverList(
        Request $request,
        $buyerOrderId,
        $shipmentId = null
    ) {

        // ============================================================
        // 1. Buyer Order
        // ============================================================

        $buyerOrder = BuyerOrder::leftJoin(
            'crops',
            'buyer_orders.crop_id',
            '=',
            'crops.id'
        )
            ->select(
                'buyer_orders.*',
                'crops.name as crop_name'
            )
            ->where(
                'buyer_orders.id',
                $buyerOrderId
            )
            ->firstOrFail();

        // ============================================================
        // 2. Convert Buyer Order Quantity → KG
        // ============================================================

        $orderQuantityKg = $this->convertOrderUnit(
            (float) $buyerOrder->quantity_required,
            $buyerOrder->unit,
            'kg'
        );

        // ============================================================
        // 3. Get Rejected Driver
        // ============================================================

        $rejectedDriverId = null;

        if ($shipmentId) {

            $shipment = DB::table('shipments')
                ->where('id', $shipmentId)
                ->where(
                    'buyer_order_id',
                    $buyerOrderId
                )
                ->first();

            if ($shipment) {

                $rejectedDriverId = $shipment->driver_id;

            }

        }

        // ============================================================
        // 4. Driver List
        // ============================================================

        $driver = Driver::leftJoin(
            'users',
            'drivers.user_id',
            '=',
            'users.id'
        )
            ->select(
                'drivers.id',
                'drivers.user_id',
                'drivers.gender',
                'drivers.license_number',
                'drivers.experience_year',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number',
                'drivers.vehicle_image',
                'drivers.load_capacity',
                'drivers.status',
                'users.name',
                'drivers.phone',
                'users.profile'
            )

            ->where(
                'drivers.status',
                'approved'
            )

            ->where(
                'drivers.is_online',
                true
            )

        // ========================================================
        // Reject လုပ်ခဲ့တဲ့ Driver ကို မပြ
        // ========================================================

            ->when(
                $rejectedDriverId,
                function ($query) use ($rejectedDriverId) {

                    $query->where(
                        'drivers.id',
                        '!=',
                        $rejectedDriverId
                    );

                }
            )

        // ========================================================
        // Driver Load Capacity
        // DB = Ton → KG
        // ========================================================

            ->whereRaw(
                'drivers.load_capacity * 1000 >= ?',
                [$orderQuantityKg]
            )

        // ========================================================
        // Search
        // ========================================================

            ->when(
                $request->search,
                function ($query) use ($request) {

                    $search = $request->search;

                    $query->where(function ($q) use ($search) {

                        $q->where(
                            'users.name',
                            'like',
                            "%{$search}%"
                        )

                            ->orWhere(
                                'drivers.phone',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'drivers.vehicle_number',
                                'like',
                                "%{$search}%"
                            );

                    });

                }
            )

            ->paginate(10)
            ->withQueryString();

        // ============================================================
        // 5. Myanmar Number
        // ============================================================

        $buyerOrder->quantity_required =
        $this->enToMmNumber(
            $buyerOrder->quantity_required
        );

        $buyerOrder->expected_price_range =
        $this->enToMmNumber(
            $buyerOrder->expected_price_range
        );

        $buyerOrder->quality_requirement =
        $this->enToMmNumber(
            $buyerOrder->quality_requirement
        );

        $buyerOrder->needed_by_date =
        $this->enToMmNumber(
            Carbon::parse(
                $buyerOrder->needed_by_date
            )->format('d-m-Y')
        );

        // ============================================================
        // 6. Return
        // ============================================================

        return view(
            'broker.shipment.driverList',
            compact(
                'buyerOrder',
                'driver',
                'shipmentId'
            )
        );
    }

    public function detail($id)
    {
        $shipment = DB::table('shipments')

        // Buyer Order
            ->leftJoin(
                'buyer_orders',
                'shipments.buyer_order_id',
                '=',
                'buyer_orders.id'
            )

        // Driver
            ->leftJoin(
                'drivers',
                'shipments.driver_id',
                '=',
                'drivers.id'
            )

        // Driver User
            ->leftJoin(
                'users as driver_users',
                'drivers.user_id',
                '=',
                'driver_users.id'
            )

        // Crop
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )

            ->select(
                'shipments.*',

                // Buyer Order
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.needed_by_date',

                // Crop
                'crops.name as crop_name',

                // Driver
                'drivers.id as driver_id',
                'drivers.phone as driver_phone',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number',
                'drivers.load_capacity',

                // Driver Name
                'driver_users.name as driver_name',
                'driver_users.profile as profile'
            )

            ->where('shipments.id', $id)

            ->first();

        if (! $shipment) {

            abort(
                404,
                'Shipment မတွေ့ရှိပါ။'
            );

        }

        return view(
            'broker.shipment.detail',
            compact('shipment')
        );
    }

    private function convertOrderUnit($qty, $from, $to)
    {
        $from = strtolower(trim($from));
        $to   = strtolower(trim($to));

        switch ($from) {

            case 'ton':
                $kg = $qty * 1000;
                break;

            case 'basket':
                $kg = $qty * 20.9;
                break;

            case 'viss':
                $kg = $qty * 1.633;
                break;

            case 'kg':
                $kg = $qty;
                break;

            default:
                $kg = $qty;
        }

        switch ($to) {

            case 'ton':
                return $kg / 1000;

            case 'basket':
                return $kg / 20.9;

            case 'viss':
                return $kg / 1.633;

            case 'kg':
                return $kg;

            default:
                return $kg;
        }
    }

    public function create($buyerOrderId, $driver_id)
    {
        $driver = Driver::leftJoin(
            'users',
            'drivers.user_id',
            '=',
            'users.id'
        )
            ->where('drivers.id', $driver_id)
            ->select(
                'drivers.*',
                'users.name',
                'users.phone'
            )
            ->firstOrFail();

        $fuelType        = $driver->fuel_type;
        $alreadyFuelType = FuelPrice::where('fuel_type', $fuelType)->exists();

        $buyerOrder = BuyerOrder::leftJoin(
            'crops',
            'buyer_orders.crop_id',
            '=',
            'crops.id'
        )
            ->where('buyer_orders.id', $buyerOrderId)
            ->select(
                'buyer_orders.*',
                'crops.name as crop_name'
            )
            ->firstOrFail();

        return view(
            'broker.shipment.create',
            compact(
                'driver',
                'buyerOrder',
                'alreadyFuelType'
            )
        );
    }

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validate
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'buyer_order_id' => 'required|exists:buyer_orders,id',
            'driver_id'      => 'required|exists:drivers,id',
        ]);

        DB::beginTransaction();

        try {

            /*
        |--------------------------------------------------------------------------
        | 2. Get Buyer Order
        |--------------------------------------------------------------------------
        */

            $buyerOrder = BuyerOrder::findOrFail(
                $request->buyer_order_id
            );

            // dd($buyerOrder->quality_requirement);

            $driver = Driver::findOrFail(
                $request->driver_id
            );

            // Driver မရှိ
            if (! $driver) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Driver မတွေ့ရှိပါ။'
                    );
            }

            // Driver Status စစ်ခြင်း
            if ($driver->status !== 'approved') {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'အတည်ပြုပြီးသော Driver ကိုသာ Shipment Assign လုပ်နိုင်ပါသည်။'
                    );
            }

            // Online Status စစ်ခြင်း
            if (! $driver->is_online) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'ရွေးချယ်ထားသော Driver သည် လက်ရှိ Offline ဖြစ်နေပါသည်။'
                    );
            }

            // dd($driver->toarray());

            /*
        |--------------------------------------------------------------------------
        | 3. Buyer Order Quantity
        |--------------------------------------------------------------------------
        */

            $orderQuantity = (float)
            $buyerOrder->quantity_required;

            // dd($orderQuantity);

            $orderUnit = strtolower(
                trim($buyerOrder->unit)
            );

            // dd($orderUnit);

            /*
        |--------------------------------------------------------------------------
        | 4. Find Matching Batches
        |--------------------------------------------------------------------------
        |
        | Same Crop
        | Same Grade
        | Quantity > 0
        |
        */

            // $batches = Batch::where(
            //     'crop_id',
            //     $buyerOrder->crop_id
            // )
            //     ->where('total_quantity', '>', 0)
            //     ->get();

            // dd($batches->toArray());

            // $batches = Batch::leftJoin(
            //     'quality__grades',
            //     'batches.grade_id',
            //     '=',
            //     'quality__grades.id'
            // )
            //     ->where(
            //         'batches.crop_id',
            //         $buyerOrder->crop_id
            //     )
            //     ->where(
            //         'batches.total_quantity',
            //         '>',
            //         0
            //     )
            //     ->where(
            //         'quality__grades.grade_name',
            //         $buyerOrder->quality_requirement
            //     )
            //     ->select(
            //         'batches.*',
            //         'quality__grades.grade_name'
            //     )
            //     ->get();

            // dd($batches->toArray());

            $batches = Batch::where(
                'crop_id',
                $buyerOrder->crop_id
            )
                ->where(
                    'total_quantity',
                    '>',
                    0
                )
                ->whereHas('grade', function ($query) use ($buyerOrder) {

                    $query->where(
                        'grade_name',
                        $buyerOrder->quality_requirement
                    );

                })
                ->with('warehouse')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // dd($batches->toarray());

            /*
        |--------------------------------------------------------------------------
        | 5. Check Available Quantity
        |--------------------------------------------------------------------------
        */

            $availableQuantity = 0;

            foreach ($batches as $batch) {

                // dd((float) $batch->total_quantity);

                $availableQuantity +=
                $this->convertUnit(
                    (float) $batch->total_quantity,
                    strtolower(trim($batch->unit)),
                    $orderUnit
                );
            }

            // dd($availableQuantity);

            if ($availableQuantity < $orderQuantity) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'လိုအပ်သော သီးနှံပမာဏ မပြည့်သေးပါ။ '
                    . 'လိုအပ်သောပမာဏမှာ '
                    . $orderQuantity
                    . ' '
                    . $buyerOrder->unit
                    . ' ဖြစ်ပြီး၊ '
                    . 'လက်ရှိရရှိနိုင်သောပမာဏမှာ '
                    . round($availableQuantity, 2)
                    . ' '
                    . $buyerOrder->unit
                    . ' သာရှိပါသည်။'
                );
            }

            /*
        |--------------------------------------------------------------------------
        | 6. Remaining Order Quantity
        |--------------------------------------------------------------------------
        */

            $remainingQuantity =
                $orderQuantity;

            /*
        |--------------------------------------------------------------------------
        | 7. Selected Batches
        |--------------------------------------------------------------------------
        */

            $selectedBatches = [];

            /*
        |--------------------------------------------------------------------------
        | 8. Select Quantity From Batches
        |--------------------------------------------------------------------------
        */

            foreach ($batches as $batch) {

                if ($remainingQuantity <= 0.0001) {
                    break;
                }

                $batchUnit = strtolower(
                    trim($batch->unit)
                );

                $batchAvailable =
                (float) $batch->total_quantity;

                // dd($batchAvailable);

                /*
            |--------------------------------------------------------------------------
            | Convert Remaining Buyer Order Quantity
            | Into Batch Unit
            |--------------------------------------------------------------------------
            */

                $requiredBatchQuantity =
                $this->convertUnit(
                    $remainingQuantity,
                    $orderUnit,
                    $batchUnit
                );

                // dd($requiredBatchQuantity);

                /*
            |--------------------------------------------------------------------------
            | Quantity To Take From Batch
            |--------------------------------------------------------------------------
            */

                $takeQuantity = min(
                    $batchAvailable,
                    $requiredBatchQuantity
                );

                // dd($takeQuantity);

                if ($takeQuantity <= 0) {
                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Convert Taken Quantity Back To Buyer Order Unit
            |--------------------------------------------------------------------------
            */

                $takenOrderQuantity =
                $this->convertUnit(
                    $takeQuantity,
                    $batchUnit,
                    $orderUnit
                );

                // dd($takenOrderQuantity);

                /*
            |--------------------------------------------------------------------------
            | Save Selected Batch
            |--------------------------------------------------------------------------
            */

                $selectedBatches[] = [

                    'batch'          =>
                    $batch,

                    'quantity'       =>
                    $takeQuantity,

                    'unit'           =>
                    $batchUnit,

                    'order_quantity' =>
                    $takenOrderQuantity,
                ];

                /*
            |--------------------------------------------------------------------------
            | Reduce Remaining Order Quantity
            |--------------------------------------------------------------------------
            */

                $remainingQuantity -=
                    $takenOrderQuantity;

                // dd($remainingQuantity);
            }

            /*
        |--------------------------------------------------------------------------
        | 9. Final Quantity Check
        |--------------------------------------------------------------------------
        */

            if ($remainingQuantity > 0.0001) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'လိုအပ်သော သီးနှံပမာဏ အပြည့်အဝ မရရှိနိုင်ပါ။'
                );
            }

            /*
        |--------------------------------------------------------------------------
        | 10. Group Selected Batches By Warehouse
        |--------------------------------------------------------------------------
        */

            $warehouseGroups =
            collect($selectedBatches)
                ->groupBy(function ($item) {

                    return $item['batch']
                        ->warehouse_id;
                });

            // dd($warehouseGroups);

            /*
        |--------------------------------------------------------------------------
        | 11. Create Shipment Per Warehouse
        |--------------------------------------------------------------------------
        */

            foreach (
                $warehouseGroups as $warehouseId => $items
            ) {

                /*
            |--------------------------------------------------------------------------
            | Warehouse
            |--------------------------------------------------------------------------
            */

                $warehouse =
                $items
                    ->first()['batch']
                    ->warehouse;

                // dd($warehouse->toarray());

                /*
            |--------------------------------------------------------------------------
            | Quantity Shipped
            |
            | Stored in Buyer Order Unit
            |--------------------------------------------------------------------------
            */

                $warehouseQuantity =
                $items->sum(
                    'order_quantity'
                );

                // dd($warehouseQuantity);

                /*
            |--------------------------------------------------------------------------
            | 12. Distance
            |--------------------------------------------------------------------------
            */

                $distanceKm =
                $this->calculateDistance(
                    $warehouse->latitude,
                    $warehouse->longitude,
                    $buyerOrder->latitude,
                    $buyerOrder->longitude
                );

                // dd($distanceKm);

                /*
            |--------------------------------------------------------------------------
            | 13. Delivery Fee
            |--------------------------------------------------------------------------
            */
                // dd($driver->fuel_type);
                $fuelPrice = FuelPrice::where(
                    'fuel_type',
                    $driver->fuel_type
                )
                    ->latest('effective_date')
                    ->value('price_per_liter');

                // dd($fuelPrice);

                if (! $fuelPrice) {
                    DB::rollBack();

                    return back()->with(
                        'error',
                        'လက်ရှိ Fuel Price မသတ်မှတ်ရသေးပါ။'
                    );
                }

                if (! $driver->fuel_consumption || $driver->fuel_consumption <= 0) {
                    DB::rollBack();

                    return back()->with(
                        'error',
                        'Driver ၏ Fuel Consumption မမှန်ကန်ပါ။'
                    );
                }

                $deliveryFee = $this->calculateDeliveryFee(
                    $distanceKm,
                    $fuelPrice,
                    $driver->fuel_consumption
                );

                // dd($deliveryFee);

                /*
            |--------------------------------------------------------------------------
            | 14. Create Shipment
            |--------------------------------------------------------------------------
            */

                $shipment =
                Shipment::create([

                    'driver_id'        =>
                    $request->driver_id,

                    'buyer_order_id'   =>
                    $buyerOrder->id,

                    'quantity_shipped' =>
                    $warehouseQuantity,

                    'distance_km'      =>
                    $distanceKm,

                    'from_location'    =>
                    $warehouse->location,

                    'to_location'      =>
                    $buyerOrder->state_region,

                    'delivery_fee'     =>
                    $deliveryFee,

                    'status'           =>
                    'pending',

                ]);

                /*
            |--------------------------------------------------------------------------
            | 15. Create Order Shipment
            |--------------------------------------------------------------------------
            |
            | This connects Buyer Order with Shipment.
            | Used to track:
            |
            | allocated -> shipped -> delivered
            |
            */

                OrderShipment::create([

                    'buyer_order_id'     =>
                    $buyerOrder->id,

                    'shipment_id'        =>
                    $shipment->id,

                    'quantity_allocated' =>
                    $warehouseQuantity,

                    'status'             =>
                    'allocated',

                ]);

                /*
            |--------------------------------------------------------------------------
            | 16. Create Shipment Items
            |--------------------------------------------------------------------------
            */

                foreach ($items as $item) {

                    $batch =
                        $item['batch'];

                    $takeQuantity =
                        $item['quantity'];

                    ShipmentItem::create([

                        'shipment_id'  =>
                        $shipment->id,

                        'batch_id'     =>
                        $batch->id,

                        'warehouse_id' =>
                        $batch->warehouse_id,

                        'quantity'     =>
                        $takeQuantity,

                        'unit'         =>
                        $batch->unit,

                    ]);

                    /*
                |--------------------------------------------------------------------------
                | 17. Deduct Batch Quantity
                |--------------------------------------------------------------------------
                */

                    $batch->decrement(
                        'total_quantity',
                        $takeQuantity
                    );
                }
            }

            /*
        |--------------------------------------------------------------------------
        | 19. Commit
        |--------------------------------------------------------------------------
        */

            DB::commit();

            /*
        |--------------------------------------------------------------------------
        | 20. Redirect
        |--------------------------------------------------------------------------
        */
            Alert::success('အောင်မြင်ပါသည်', 'Shipment ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');
            return to_route('buyerOrder#list');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    private function convertUnit($qty, $from, $to)
    {
        $from = strtolower(trim($from));
        $to   = strtolower(trim($to));

        // Base Unit = KG

        switch ($from) {

            case 'ton':
                $kg = $qty * 1000;
                break;

            case 'basket':
                $kg = $qty * 20.9;
                break;

            case 'viss':
                $kg = $qty * 1.633;
                break;

            case 'kg':
                $kg = $qty;
                break;

            default:
                $kg = $qty;
        }

        switch ($to) {

            case 'ton':
                return $kg / 1000;

            case 'basket':
                return $kg / 20.9;

            case 'viss':
                return $kg / 1.633;

            case 'kg':
                return $kg;

            default:
                return $kg;
        }
    }

    private function calculateDistance(
        $fromLat,
        $fromLng,
        $toLat,
        $toLng
    ) {

        $earthRadius = 6371;

        $latDifference =
            deg2rad($toLat - $fromLat);

        $lngDifference =
            deg2rad($toLng - $fromLng);

        $a =
        sin($latDifference / 2) *
        sin($latDifference / 2)
         +
        cos(deg2rad($fromLat)) *
        cos(deg2rad($toLat)) *
        sin($lngDifference / 2) *
        sin($lngDifference / 2);

        $c =
        2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );

        return round(
            $earthRadius * $c,
            2
        );
    }

    private function calculateDeliveryFee(
        $distanceKm,
        $fuelPrice,
        $fuelConsumption
    ) {

        /*
        |--------------------------------------------------------------------------
        | Fuel Required
        |--------------------------------------------------------------------------
        */

        $fuelRequired =
            $distanceKm / $fuelConsumption;

        /*
        |--------------------------------------------------------------------------
        | Fuel Cost
        |--------------------------------------------------------------------------
        */

        $fuelCost =
            $fuelRequired * $fuelPrice;

        /*
        |--------------------------------------------------------------------------
        | Maintenance + Driver + Profit
        |--------------------------------------------------------------------------
        */

        $otherCost =
            $distanceKm * 500;

        /*
        |--------------------------------------------------------------------------
        | Total Delivery Fee
        |--------------------------------------------------------------------------
        */

        return round(
            $fuelCost + $otherCost,
            2
        );
    }

    public function fuelCreate($buyerOrderId, $driver_id)
    {
        // drivers table ထဲမှာ လက်ရှိရှိနေတဲ့ fuel type အားလုံး
        $fuelTypes = Driver::whereNotNull('fuel_type')
            ->where('fuel_type', '!=', '')
            ->distinct()
            ->orderBy('fuel_type')
            ->pluck('fuel_type');

        // fuel_prices ထဲက ရှိပြီးသား price တွေ
        $fuelPrices = FuelPrice::get();

        return view('broker.fuel.create', compact('fuelPrices', 'fuelTypes', 'buyerOrderId', 'driver_id'));
    }

    public function fuelStore(Request $request)
    {
        $request->validate([
            'fuel_type'         => ['required', 'array'],
            'fuel_type.*'       => ['required', 'string'],

            'price_per_liter'   => ['required', 'array'],
            'price_per_liter.*' => [
                'required',
                'numeric',
                'min:0',
            ],

            'effective_date'    => [
                'required',
                'date',
            ],
        ]);

        // dd($request->toarray());

        foreach ($request->fuel_type as $index => $fuelType) {

            FuelPrice::updateOrCreate(
                [
                    'fuel_type' => $fuelType,
                ],
                [
                    'price_per_liter' => $request->price_per_liter[$index],
                    'effective_date'  => $request->effective_date,
                ]
            );
        }

        Alert::success('အောင်မြင်ပါသည်', 'ဆီဈေးသတ်မှတ်ခြင်အောင်မြင်ပါသည်');

        return to_route('broker#shipment#create', [
            'buyerOrderId' => $request->buyerOrderId,
            'driver_id'    => $request->driver_id,
        ]);
    }

    public function enToMmNumber($number)
    {

        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
