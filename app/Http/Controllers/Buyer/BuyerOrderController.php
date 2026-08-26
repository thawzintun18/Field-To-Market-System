<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BrokerPayment;
use App\Models\Buyer;
use App\Models\BuyerOrder;
use App\Models\Buying_Station;
use App\Models\Invoice;
use App\Models\Purchase;
use App\Models\Shipment;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BuyerOrderController extends Controller
{
    //brokerList
    public function brokerList()
    {

        $buyer = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->select('users.name', 'users.phone', 'buying__stations.id', 'buying__stations.station_name', 'buying__stations.address', 'buying__stations.state_region', 'buying__stations.township', 'buying__stations.latitude', 'buying__stations.longitude')
            ->get()
            ->map(function ($item) {
                $item->phone       = $this->enToMmNumber($item->phone);
                $item->latitudeMM  = $this->enToMmNumber($item->latitude);
                $item->longitudeMM = $this->enToMmNumber($item->longitude);
                return $item;
            });

        // dd($buyer->toarray());

        return view('buyer.buyerOrder.brokerList', compact('buyer'));
    }

    //warehouseList
    public function warehouseList($id)
    {

        $warehouse = Warehouse::leftJoin('buying__stations', 'warehouses.buying_station_id', 'buying__stations.id')
            ->leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('warehouses.buying_station_id', $id)
            ->select(
                'warehouses.id',
                'warehouses.name',
                'warehouses.location',
                'warehouses.city',
                'warehouses.capacity',
                'warehouses.latitude',
                'warehouses.longitude',
                'users.name as broker_name')
            ->get()
            ->map(function ($item) {
                $item->latitudeMM  = $this->enToMmNumber($item->latitude);
                $item->longitudeMM = $this->enToMMNumber($item->longitude);

                return $item;
            });

        // dd($warehouse->toarray());

        return view('buyer.buyerOrder.warehouseList', compact('warehouse'));

    }

    //batchList
    public function batchList($id)
    {

        $warehouse_id = $id;

        $broker_id = Warehouse::leftJoin('buying__stations', 'warehouses.buying_station_id', 'buying__stations.id')
            ->where('warehouses.id', $warehouse_id)
            ->value('buying__stations.owner_user_id');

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
            ->where('buying__stations.owner_user_id', $broker_id)
            ->where('warehouses.id', $id)
            ->select(
                'buying__stations.owner_user_id',
                'warehouses.id',
                'buying__stations.id as broker_id',
                'warehouses.name',
                'batches.id as batch_id',
                'batches.batch_code',
                'batches.total_quantity',
                'batches.unit',
                'crops.name as crop_name',
                'quality__grades.grade_name'
            )
            ->orderByDesc('batches.id')
            ->paginate(5);

        $batchList->getCollection()->transform(function ($item) {

            $item->total_quantity = $this->enToMmNumber(number_format($item->total_quantity, 0));
            return $item;
        });

        // dd($batchList->toarray());

        return view('buyer.buyerOrder.batchList', compact('batchList', 'warehouse_id'));

    }

    //directPage
    public function directPage($broker_id, $batch_id)
    {

        $batch_id = $batch_id;

        $broker_id = $broker_id;

        $warehouse_id = Warehouse::where('buying_station_id', $broker_id)->value('id');

        $crop_name = Purchase::leftJoin('purchase__requests', 'purchases.purchase_request_id', '=', 'purchase__requests.id')
            ->leftJoin('buying__stations', 'purchase__requests.broker_id', '=', 'buying__stations.id')
            ->leftJoin('farmer__crops', 'purchases.farmer_crops_id', '=', 'farmer__crops.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', '=', 'crops.id')
            ->where('buying__stations.id', $broker_id)
            ->select(
                'crops.id as crop_id',
                'crops.name as crop_name',
            )
            ->distinct()
            ->get();

        return view('buyer.buyerOrder.create', compact('broker_id', 'crop_name', 'warehouse_id', 'batch_id'));

    }

    // create
    public function create(Request $request)
    {
        // dd($request->toArray());
        $this->CheckData($request);

        $buyer_id = Buyer::leftJoin(
            'users',
            'buyers.user_id',
            '=',
            'users.id'
        )
            ->where('users.id', Auth::user()->id)
            ->value('buyers.id');

        $purchase = Purchase::join(
            'farmer__crops',
            'purchases.farmer_crops_id',
            '=',
            'farmer__crops.id'
        )
            ->where('farmer__crops.crop_id', $request->crop_id)
            ->whereNotNull('purchases.purchased_at')
            ->orderByDesc('purchases.purchased_at')
            ->select(
                'purchases.purchased_at'
            )
            ->first();

/*
    |--------------------------------------------------------------------------
    | If Purchase Found
    |--------------------------------------------------------------------------
    */

        if ($purchase) {

            $purchasedAt = Carbon::parse(
                $purchase->purchased_at
            );

            $neededByDate = Carbon::parse(
                $request->needed_by_date
            );

            /*
        | needed_by_date must be
        | equal to OR greater than purchased_at
        */

            if ($neededByDate->lt($purchasedAt)) {

                Alert::error(
                    'မအောင်မြင်ပါ',
                    'လိုအပ်သည့်ရက်သည် အဝယ်ဒိုင်မှ ဝယ်ယူထားသောရက်ထက် စော၍မရပါ။'
                );

                return back()
                    ->withInput();
            }
        }

        $data = $this->GetData(
            $request,
            $buyer_id
        );

        $data['latitude'] =
        $request->latitude;

        $data['longitude'] =
        $request->longitude;

        // dd($data);

        BuyerOrder::create($data);

        Alert::success(
            'အောင်မြင်ပါသည်',
            'ဝယ်ယူမှုအော်ဒါကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။'
        );

        return to_route(
            'buyer-order#list'
        );
    }

    //list
    public function list()
    {
        $buyerId = Buyer::where('user_id', Auth::user()->id)->value('id');

        $buyerOrders = BuyerOrder::leftJoin(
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
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select(
                'buyer_orders.id',
                'buying__stations.station_name',
                'crops.name as crop_name',
                'buyer_orders.broker_id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'buyer_orders.needed_by_date'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->paginate(5);

        $buyerOrders->getCollection()->transform(function ($item) {

            $today        = Carbon::today();
            $neededByDate = Carbon::parse($item->needed_by_date);

            $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required, 0));
            $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range, 0));

            $item->is_needed_date_expired = $neededByDate->lt($today);

            $item->alreadyShipment = Shipment::where(
                'buyer_order_id',
                $item->id
            )->exists();

            return $item;
        });

        return view('buyer.buyerOrder.list', compact('buyerOrders'));

    }

    //delete
    public function delete($id)
    {

        BuyerOrder::where('id', $id)->delete();

        return back();

    }

    //detail
    public function detail($id)
    {

        $buyerId = Buyer::where('user_id', Auth::user()->id)->value('id');

        $buyerOrders = BuyerOrder::leftJoin(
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
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('buyer_orders.buyer_id', $buyerId)
            ->where('buyer_orders.id', $id)
            ->select(
                'buyers.township as buyer_township',
                'users.phone as buying_station_phone',
                'buying__stations.address as buying_station_address',
                'buying__stations.township as buying_station_township',
                'buying__stations.state_region as buying_station_stateRegion',
                'buying__stations.latitude',
                'buying__stations.longitude',
                'buyer_orders.broker_id as broker_id',
                'buying__stations.station_name',
                'crops.name as crop_name',
                'buyer_orders.quantity_required',
                'buyer_orders.id',
                'buyer_orders.unit',
                'buyer_orders.quality_requirement',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'buyer_orders.needed_by_date',
                'buyer_orders.created_at',
                // 'buyer_orders.address',
                // 'buyer_orders.township',
                // 'buyer_orders.state_region',
            )
            ->orderByDesc('buyer_orders.created_at')
            ->get()
            ->map(function ($item) {
                $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required, 0));
                $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range, 0));
                $item->buying_station_phone = $this->enToMmNumber($item->buying_station_phone);
                $item->needed_by_date       = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));
                return $item;
            });

        // dd($buyerOrders->toarray());

        $invoice = Invoice::where('buyer_order_id', $id)
            ->get()
            ->map(function ($item) {
                $item->unit_price   = $this->enToMmNumber($item->unit_price);
                $item->total_amount = $this->enToMmNumber(number_format($item->total_amount, 0));
                $item->issued_at    = $this->enToMmNumber(Carbon::parse($item->issued_at)->format('d-m-Y'));
                return $item;
            });

        // dd($invoice->toarray());

        $paidAmount        = 0;
        $totalAmount       = 0;
        $totalAmountMy     = 0;
        $remainingAmount   = 0;
        $remainingAmountMy = 0;

        if ($invoice->isNotEmpty()) {

            $paidAmount = BrokerPayment::where('invoice_id', $invoice->first()->id)
                ->sum('amount');

            $totalAmount = (float) $invoice->first()->getRawOriginal('total_amount');

            $totalAmountMy = $this->enToMmNumber(number_format($totalAmount, 0));

            $remainingAmount = $totalAmount - $paidAmount;

            $remainingAmountMy = $this->enToMmNumber(number_format($remainingAmount, 0));
        }

        return view('buyer.buyerOrder.detail', compact('buyerOrders', 'invoice', 'paidAmount', 'totalAmount', 'remainingAmount', 'totalAmountMy', 'remainingAmountMy'));

    }

    //edit
    public function edit($buyer_order_id, $broker_id)
    {
        $crop_name = Purchase::leftJoin(
            'purchase__requests',
            'purchases.purchase_request_id',
            '=',
            'purchase__requests.id'
        )
            ->leftJoin(
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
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
            ->where(
                'buying__stations.id',
                $broker_id
            )
            ->select(
                'crops.id as crop_id',
                'crops.name as crop_name'
            )
            ->distinct()
            ->get();

        $buyerId = Buyer::where(
            'user_id',
            Auth::user()->id
        )->value('id');

        $buyerOrders = BuyerOrder::leftJoin(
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
            ->where(
                'buyer_orders.buyer_id',
                $buyerId
            )
            ->where(
                'buyer_orders.id',
                $buyer_order_id
            )
            ->select(
                'buyer_orders.*',
                'buying__stations.id as buying_station_id',
                'buying__stations.station_name',
                'crops.name as crop_name'
            )
            ->firstOrFail();

        $today        = Carbon::today();
        $neededByDate = Carbon::parse($buyerOrders->needed_by_date);

        $is_needed_date_expired = $neededByDate->lt($today);

        // dd($buyerOrders->toArray());

        return view(
            'buyer.buyerOrder.edit',
            compact(
                'crop_name',
                'buyerOrders',
                'is_needed_date_expired'
            )
        );
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());

        $buyerOrder = BuyerOrder::where('id', $id)
            ->select('needed_by_date')
            ->firstOrFail();

        $today = Carbon::today();

        $neededByDate = Carbon::parse(
            $buyerOrder->needed_by_date
        );

        $is_needed_date_expired = $neededByDate->lt($today);

        $this->UpdateCheckData($request, $is_needed_date_expired);

        if ($is_needed_date_expired) {

            BuyerOrder::where('id', $id)
                ->update([
                    'needed_by_date' => $request->needed_by_date,
                ]);

            Alert::success(
                'အောင်မြင်ပါသည်',
                'လိုအပ်သည့်ရက်ကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။'
            );

            return to_route('buyer-order#list');
        }

        // dd($request->all());

        $data = $this->updateGetData($request);

        $purchase = Purchase::join(
            'farmer__crops',
            'purchases.farmer_crops_id',
            '=',
            'farmer__crops.id'
        )
            ->where('farmer__crops.crop_id', $request->crop_id)
            ->whereNotNull('purchases.purchased_at')
            ->orderByDesc('purchases.purchased_at')
            ->select(
                'purchases.purchased_at'
            )
            ->first();

/*
    |--------------------------------------------------------------------------
    | If Purchase Found
    |--------------------------------------------------------------------------
    */

        if ($purchase) {

            $purchasedAt = Carbon::parse(
                $purchase->purchased_at
            );

            $neededByDate = Carbon::parse(
                $request->needed_by_date
            );

            /*
        | needed_by_date must be
        | equal to OR greater than purchased_at
        */

            if ($neededByDate->lt($purchasedAt)) {

                Alert::error(
                    'မအောင်မြင်ပါ',
                    'လိုအပ်သည့်ရက်သည် အဝယ်ဒိုင်မှ ဝယ်ယူထားသောရက်ထက် စော၍မရပါ။'
                );

                return back()
                    ->withInput();
            }
        }

        // dd($data);

        BuyerOrder::where(
            'id',
            $id
        )->update($data);

        Alert::success(
            'အောင်မြင်ပါသည်',
            'ဝယ်ယူမှုအော်ဒါကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။'
        );

        return to_route(
            'buyer-order#list'
        );
    }

    private function updateGetData(Request $request)
    {
        return [
            'crop_id'              => $request->crop_id,
            'quantity_required'    => $request->quantity_required,
            'unit'                 => $request->unit,
            'expected_price_range' => $request->expected_price_range,
            'quality_requirement'  => $request->quality_requirement,
            'address'              => $request->address,
            'township'             => $request->township,
            'state_region'         => $request->state_region,
            'latitude'             => $request->latitude,
            'longitude'            => $request->longitude,
            'needed_by_date'       => $request->needed_by_date,
        ];
    }

    private function UpdateCheckData(Request $request, $is_needed_date_expired)
    {
        if ($is_needed_date_expired) {

            return $request->validate([
                'needed_by_date' => [
                    'required',
                    'date',
                    'after_or_equal:today',
                ],
            ], [
                'needed_by_date.required'       =>
                'လိုအပ်သည့်ရက်ကို ထည့်ပေးပါ။',

                'needed_by_date.date'           =>
                'မှန်ကန်သော ရက်စွဲဖြစ်ရပါမည်။',

                'needed_by_date.after_or_equal' =>
                'လိုအပ်သည့်ရက်သည် ယနေ့ သို့မဟုတ် ယနေ့နောက်ပိုင်း ဖြစ်ရပါမည်။',
            ]);
        }

        return $request->validate([

            'crop_id'              => 'required|integer',

            'quantity_required'    =>
            'required|numeric|min:0.001',

            'unit'                 =>
            'required|string',

            'expected_price_range' =>
            'nullable|numeric|min:0',

            'quality_requirement'  =>
            'nullable|string',

            'address'              => 'required|string|max:1000',
            'township'             => 'required|string|max:255',
            'state_region'         => 'required|string|max:255',

            'latitude'             =>
            'required|numeric|between:-90,90',

            'longitude'            =>
            'required|numeric|between:-180,180',

            'needed_by_date'       =>
            'nullable|date',

        ]);
    }

    private function CheckData(Request $request)
    {
        return $request->validate([

            'batch_id'             => 'required|integer',

            'crop_id'              => 'required|integer',
            'batch_id'             => 'required|integer',

            'quantity_required'    =>
            'required|numeric|min:0.001',

            'unit'                 =>
            'required|string',

            'expected_price_range' =>
            'nullable|numeric|min:0',

            'quality_requirement'  =>
            'nullable|string',

            'address'              => 'required|string|max:1000',
            'township'             => 'required|string|max:255',
            'state_region'         => 'required|string|max:255',

            'latitude'             =>
            'required|numeric|between:-90,90',

            'longitude'            =>
            'required|numeric|between:-180,180',

            'needed_by_date'       =>
            'nullable|date',

        ]);
    }

    //GetData
    private function GetData(Request $request, $buyer_id)
    {
        return [

            'buyer_id'             =>
            $buyer_id,

            'broker_id'            =>
            $request->broker_id,

            'crop_id'              =>
            $request->crop_id,

            'quantity_required'    =>
            $request->quantity_required,

            'unit'                 =>
            $request->unit,

            'expected_price_range' =>
            $request->expected_price_range,

            'quality_requirement'  =>
            $request->quality_requirement,

            'address'              =>
            $request->address,

            'township'             =>
            $request->township,

            'state_region'         =>
            $request->state_region,

            'latitude'             =>
            $request->latitude,

            'longitude'            =>
            $request->longitude,

            'needed_by_date'       =>
            $request->needed_by_date,

            'status'               => 'pending',
        ];
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
