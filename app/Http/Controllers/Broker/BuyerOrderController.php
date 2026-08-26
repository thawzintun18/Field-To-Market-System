<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BrokerPaymentMethod;
use App\Models\BuyerOrder;
use App\Models\Invoice;
use App\Models\Quality_Grade;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerOrderController extends Controller
{
    //list
    public function list()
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
            ->leftJoin('invoices', 'buyer_orders.id', '=', 'invoices.buyer_order_id')
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('buying__stations.owner_user_id', Auth::id())
            ->select(
                'buyer_orders.id as buyer_order_id',
                'buyers.business_name',
                'crops.name as crop_name',
                'buyer_orders.quality_requirement',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'buyer_orders.needed_by_date',
                'invoices.id as invoices_id'
            )
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        [
                            'buyers.business_name',
                            'crops.name',
                            'buyer_orders.quality_requirement',
                            'buyer_orders.quantity_required',
                            'buyer_orders.unit',
                            'buyer_orders.expected_price_range',
                            'buyer_orders.needed_by_date',
                        ],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->orderByDesc('buyer_orders.created_at')
            ->paginate(5);

        $buyerOrders->getCollection()->transform(function ($item) {

            $today                      = Carbon::today();
            $neededByDate               = Carbon::parse($item->needed_by_date);
            $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required, 0));
            $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range, 0));
            $item->needed_by_dateMM     = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));

            $item->is_needed_date_expired = $neededByDate->lt($today);

            return $item;
        });

        // dd($buyerOrders->toArray());

        return view('broker.buyerOrder.list', compact('buyerOrders'));

    }

    //old
    //select
    // public function select(Request $request)
    // {

    //     $buyerOrder = BuyerOrder::findOrFail($request->id);

    //     $allowedTransitions = [
    //         'pending'    => ['processing', 'cancelled'],
    //         'processing' => ['partial', 'cancelled'],
    //         'partial'    => ['fulfilled'],
    //         'fulfilled'  => [],
    //         'cancelled'  => [],
    //     ];

    //     if (! in_array($request->status, $allowedTransitions[$buyerOrder->status])) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'ဤအခြေအနေသို့ ပြောင်းလဲ၍ မရပါ။',
    //         ], 422);
    //     }

    //     $buyerOrder->update([
    //         'status' => $request->status,
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'ဝယ်ယူအော်ဒါ အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
    //     ]);

    // }

    //new
    public function select(Request $request)
    {

        $request->validate([
            'id'     => 'required|integer|exists:buyer_orders,id',
            'status' => 'required|string',
        ]);

/*
    |--------------------------------------------------------------------------
    | Get Buyer Order
    |--------------------------------------------------------------------------
    */

        $buyerOrder = BuyerOrder::findOrFail($request->id);

/*
    |--------------------------------------------------------------------------
    | Allowed Status Transitions
    |--------------------------------------------------------------------------
    */

        $allowedTransitions = [
            'pending'    => ['processing', 'cancelled'],
            'processing' => ['partial', 'cancelled'],
            'partial'    => ['fulfilled'],
            'fulfilled'  => [],
            'cancelled'  => [],
        ];

/*
    |--------------------------------------------------------------------------
    | Check Status Transition
    |--------------------------------------------------------------------------
    */

        if (
            ! in_array(
                $request->status,
                $allowedTransitions[$buyerOrder->status] ?? []
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'ဤအခြေအနေသို့ ပြောင်းလဲ၍ မရပါ။',
            ], 422);
        }

/*
    |--------------------------------------------------------------------------
    | Partial -> Fulfilled
    |--------------------------------------------------------------------------
    |
    | Warehouse / Batch ထဲမှာ
    | Crop + Grade + Quantity ပြည့်မပြည့် စစ်မယ်
    |
    */

        if (
            $buyerOrder->status === 'partial' &&
            $request->status === 'fulfilled'
        ) {

            $checkResult = $this->checkBuyerOrderBatchAvailability(
                $buyerOrder
            );

            /*
        |--------------------------------------------------------------------------
        | Quantity မပြည့်ပါက Fulfilled မပြောင်းရ
        |--------------------------------------------------------------------------
        */

            if (! $checkResult['fulfilled']) {

                // Alert::warning(
                //     'အော်ဒါ မပြည့်စုံသေးပါ',
                //     'မှာယူထားသော သီးနှံ၊ အရည်အသွေးနှင့် အရေအတွက် ပြည့်စုံမှုမရှိသေးပါ။ '
                //     . 'လက်ရှိတွင် Partial အခြေအနေတွင်သာ ထားရှိနိုင်ပါသည်။'
                // );

                // return back()->withInput();

                return response()->json([
                    'success' => false,
                    'message' =>
                    'မှာယူထားသော သီးနှံ၊ အရည်အသွေးနှင့် အရေအတွက် ပြည့်စုံမှုမရှိသေးပါ။ '
                    . 'လက်ရှိတွင် Partial အခြေအနေတွင်သာ ထားရှိနိုင်ပါသည်။'
                    ,
                ]);

            }
        }

/*
    |--------------------------------------------------------------------------
    | Update Status
    |--------------------------------------------------------------------------
    */

        $buyerOrder->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' =>
            'ဝယ်ယူအော်ဒါ အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    private function checkBuyerOrderBatchAvailability($buyerOrder)
    {
        /*
    |--------------------------------------------------------------------------
    | Required Quantity
    |--------------------------------------------------------------------------
    */

        $requiredQuantity = (float) $buyerOrder->quantity_required;

        $requiredUnit = $buyerOrder->unit;

        /*
    |--------------------------------------------------------------------------
    | Total Available Quantity
    |--------------------------------------------------------------------------
    |
    | Base Unit = KG
    |
    */

        $totalAvailableKg = 0;

        /*
    |--------------------------------------------------------------------------
    | Get Buying Station Warehouses
    |--------------------------------------------------------------------------
    */

        $warehouses = Warehouse::where(
            'buying_station_id',
            $buyerOrder->broker_id
        )
            ->orderBy('id')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Loop Warehouse
    |--------------------------------------------------------------------------
    */

        foreach ($warehouses as $warehouse) {

            /*
        |--------------------------------------------------------------------------
        | Get Batches in Current Warehouse
        |--------------------------------------------------------------------------
        */

            $batches = Batch::where(
                'warehouse_id',
                $warehouse->id
            )
                ->where(
                    'crop_id',
                    $buyerOrder->crop_id
                )
                ->orderBy('id')
                ->get();

            /*
        |--------------------------------------------------------------------------
        | Loop Batch
        |--------------------------------------------------------------------------
        */

            foreach ($batches as $batch) {

                /*
            |--------------------------------------------------------------------------
            | Check Crop
            |--------------------------------------------------------------------------
            */

                if (
                    (int) $batch->crop_id !==
                    (int) $buyerOrder->crop_id
                ) {
                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Check Grade
            |--------------------------------------------------------------------------
            */

                $grade = Quality_Grade::where(
                    'id',
                    $batch->grade_id
                )
                    ->where(
                        'crop_id',
                        $buyerOrder->crop_id
                    )
                    ->first();

                if (! $grade) {
                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Buyer Order Grade
            |--------------------------------------------------------------------------
            */

                if (
                    ! empty($buyerOrder->quality_requirement)
                    &&
                    $grade->grade_name !==
                    $buyerOrder->quality_requirement
                ) {
                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Batch Quantity
            |--------------------------------------------------------------------------
            */

                $batchQuantity = (float) $batch->total_quantity;

                if ($batchQuantity <= 0) {
                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Convert Batch Quantity -> KG
            |--------------------------------------------------------------------------
            */

                $batchKg = $this->convertUnit(
                    $batchQuantity,
                    $batch->unit,
                    'kg'
                );

                /*
            |--------------------------------------------------------------------------
            | Add Available Quantity
            |--------------------------------------------------------------------------
            */

                $totalAvailableKg += $batchKg;

                /*
            |--------------------------------------------------------------------------
            | Stop When Required Quantity Reached
            |--------------------------------------------------------------------------
            */

                $requiredKg = $this->convertUnit(
                    $requiredQuantity,
                    $requiredUnit,
                    'kg'
                );

                if ($totalAvailableKg >= $requiredKg) {

                    return [
                        'fulfilled'          => true,

                        'required_quantity'  =>
                        $requiredQuantity . ' ' . $requiredUnit,

                        'available_quantity' =>
                        $this->convertUnit(
                            $totalAvailableKg,
                            'kg',
                            $requiredUnit
                        ) . ' ' . $requiredUnit,
                    ];
                }
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Quantity Not Enough
    |--------------------------------------------------------------------------
    */

        $requiredKg = $this->convertUnit(
            $requiredQuantity,
            $requiredUnit,
            'kg'
        );

        return [
            'fulfilled'          => false,

            'required_quantity'  =>
            $requiredQuantity . ' ' . $requiredUnit,

            'available_quantity' =>
            $this->convertUnit(
                $totalAvailableKg,
                'kg',
                $requiredUnit
            ) . ' ' . $requiredUnit,
        ];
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

    //detail
    public function detail($id)
    {

        $buyerOrders = BuyerOrder::leftJoin(
            'buyers',
            'buyer_orders.buyer_id',
            '=',
            'buyers.id'
        )
            ->leftJoin(
                'users',
                'buyers.user_id',
                '=',
                'users.id'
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
            ->where('buying__stations.owner_user_id', Auth::id())
            ->where('buyer_orders.id', $id)
            ->select(
                'buying__stations.id as broker_id',
                'users.phone',
                'buyers.business_name',
                'crops.name as crop_name',
                'buyer_orders.id',
                'buyer_orders.quality_requirement',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'buyer_orders.needed_by_date',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.latitude',
                'buyer_orders.longitude'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->get()
            ->map(function ($item) {

                $today        = Carbon::today();
                $neededByDate = Carbon::parse($item->needed_by_date);

                $item->phone                = $this->enToMmNumber($item->phone);
                $item->latitudeMM           = $this->enToMmNumber($item->latitude);
                $item->longitudeMM          = $this->enToMmNumber($item->longitude);
                $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required));
                $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range));
                $item->needed_by_date       = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));

                $item->is_needed_date_expired = $neededByDate->lt($today);

                return $item;
            });

        $invoice = Invoice::where('buyer_order_id', $id)
            ->orderByDesc('created_at')
            ->paginate(5);

        $invoice->getCollection()->transform(function ($item) {
            $item->unit_price   = $this->enToMmNumber(number_format($item->unit_price, 0));
            $item->total_amount = $this->enToMmNumber(number_format($item->total_amount, 0));
            $item->issued_at    = $this->enToMmNumber(Carbon::parse($item->issued_at)->format('d-m-Y'));
            return $item;
        });

        $brokerId = $buyerOrders->first()->broker_id;

        // $buyer_order_id = $buyerOrders->first()->id;

        $buyer_invoice = Invoice::where('buyer_order_id', $id)->exists();
        // dd($buyer_invoice);
        $hasPaymentMethod = BrokerPaymentMethod::where('broker_id', $brokerId)
            ->where('status', 'active')
            ->exists();
        // dd($hasPaymentMethod);

        $unit = BuyerOrder::where('id', $id)->value('unit');

        return view('broker.buyerOrder.detail', compact('buyerOrders', 'invoice', 'unit', 'hasPaymentMethod', 'buyer_invoice'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
