<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\CropConversion;
use App\Models\Purchase;
use App\Models\Quality_Grade;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class BatchController extends Controller
{
    //directPage
    public function directPage($id)
    {

        $warehouse_id = Warehouse::where('id', $id)
            ->value('id');

        $crop_name = Purchase::leftJoin('purchase__requests', 'purchases.purchase_request_id', '=', 'purchase__requests.id')
            ->leftJoin('buying__stations', 'purchase__requests.broker_id', '=', 'buying__stations.id')
            ->leftJoin('farmer__crops', 'purchases.farmer_crops_id', '=', 'farmer__crops.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', '=', 'crops.id')
            ->where('buying__stations.owner_user_id', Auth::id())
            ->select(
                'crops.id as crop_id',
                'crops.name as crop_name'
            )
            ->distinct()
            ->get();

        return view('broker.batch.create', compact('warehouse_id', 'crop_name'));
    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $purchaseIds = $this->GetPurchaseIds($request);

        if ($purchaseIds->isEmpty()) {

            Alert::warning(
                'သတိပြုပါ',
                'ရွေးချယ်ထားသော သီးနှံ၊ အရည်အသွေးအဆင့်နှင့် ယူနစ်အတွက် Batch ထဲသို့ ထည့်ရန် ဝယ်ယူထားသော သီးနှံအသစ် မရှိသေးပါ။'
            );

            return back()->withInput();
        }

        $warehouse = Warehouse::findOrFail($request->warehouse_id);

        $totalQuantity = Purchase::whereIn('id', $purchaseIds)
            ->sum('net_weight');

        $usedMT = 0;
        switch ($request->unit) {

            case 'basket':

                $kgPerTin = $request->basket_kg;
                $usedMT   = ($totalQuantity * $kgPerTin) / 1000;

                break;

            case 'viss':

                $usedMT = ($totalQuantity * 1.632932) / 1000;

                break;

            case 'kg':

                $usedMT = $totalQuantity / 1000;

                break;

            case 'ton':

                $usedMT = $totalQuantity;

                break;
        }

        if ($usedMT > $warehouse->capacity) {

            Alert::error(
                'သိုလှောင်ရုံ နေရာမလုံလောက်ပါ',
                "သိမ်းဆည်းရန် {$usedMT} MT လိုအပ်သော်လည်း လက်ကျန် {$warehouse->capacity} MT သာရှိပါသည်။"
            );

            return back()->withInput();
        }

        DB::transaction(function () use ($request, $purchaseIds, $warehouse, $usedMT) {

            $data = $this->GetData($request, $purchaseIds);

            $batch = Batch::create($data);

            CropConversion::updateOrCreate(
                [
                    'crop_id' => $request->crop_id,
                ],
                [
                    'kg_per_tin' => $request->basket_kg,
                ]
            );

            foreach ($purchaseIds as $purchaseId) {

                BatchItem::create([
                    'batch_id'    => $batch->id,
                    'purchase_id' => $purchaseId,
                ]);

            }

            // $warehouse = Warehouse::findOrFail($request->warehouse_id);

            // $usedMT = 0;

            // switch ($request->unit) {

            //     case 'basket':

            //         $kgPerTin = CropConversion::where('crop_id', $request->crop_id)
            //             ->value('kg_per_tin');

            //         $usedMT = ($batch->total_quantity * $kgPerTin) / 1000;

            //         break;

            //     case 'viss':

            //         $usedMT = ($batch->total_quantity * 1.632932) / 1000;

            //         break;

            //     case 'kg':

            //         $usedMT = $batch->total_quantity / 1000;

            //         break;

            //     case 'ton':

            //         $usedMT = $batch->total_quantity;

            //         break;
            // }

            $warehouse->capacity -= $usedMT;
            $warehouse->save();

        });

        Alert::success('အောင်မြင်ပါသည်', 'သီးနှံ Batch ကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('warehouse#detail', $request->warehouse_id);

    }

    //GetPurchaseIds
    private function GetPurchaseIds($request)
    {
        return DB::table('purchases')
            ->join('quality__checks', 'quality__checks.purchase_id', '=', 'purchases.id')
            ->join('farmer__crops', 'farmer__crops.id', '=', 'purchases.farmer_crops_id')
            ->join('quality__grades', 'quality__checks.assigned_grade_id', '=', 'quality__grades.id')
            ->where('farmer__crops.crop_id', $request->crop_id)
            ->where('quality__grades.grade_name', $request->grade_name)
            ->whereExists(function ($query) use ($request) {
                $query->select(DB::raw(1))
                    ->from('harvests')
                    ->whereColumn('harvests.farmer_crop_id', 'farmer__crops.id')
                    ->where('harvests.unit', $request->unit);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('batch_items')
                    ->whereColumn('batch_items.purchase_id', 'purchases.id');
            })
            ->pluck('purchases.id');
    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'crop_id'    => 'required',
            'grade_name' => 'required',
            'unit'       => 'required',
        ]);
    }

    //GetData
    private function GetData($request, $purchaseIds)
    {

        $totalQuantity = Purchase::whereIn('id', $purchaseIds)
            ->sum('net_weight');

        $grade_id = Quality_Grade::where('grade_name', $request->grade_name)->value('id');

        return [
            'batch_code'     => 'BATCH-' . date('Y') . '-' . str_pad(Batch::count() + 1, 4, '0', STR_PAD_LEFT),
            'crop_id'        => $request->crop_id,
            'grade_id'       => $grade_id,
            'warehouse_id'   => $request->warehouse_id,
            'unit'           => $request->unit,
            'total_quantity' => $totalQuantity,
        ];
    }

    //detail
    public function detail($id)
    {

        $batch = Batch::where('id', $id)->first();

        $warehouse = Warehouse::where('id', $batch->warehouse_id)->first();

        $purchaseList = BatchItem::leftJoin(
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
            ->where('batch_items.batch_id', $id)
            ->where('buying__stations.owner_user_id', Auth::id())
            ->select(
                'purchases.id as purchase_id',
                'purchases.purchased_at',
                'crops.name as crop_name',
                'quality__grades.grade_name',
                'purchases.net_weight',
                'batches.unit'
            )
            ->orderByDesc('purchases.purchased_at')
            ->paginate(5);

        $purchaseList->getCollection()->transform(function ($item) {
            $item->purchased_at = $this->enToMmNumber(Carbon::parse($item->purchased_at)->format('d-m-Y'));
            $item->net_weight   = $this->enToMmNumber( number_format($item->net_weight , 0) );

            return $item;
        });

        // dd($purchaseList->toarray());

        return view('broker.batch.detail', compact('batch', 'warehouse', 'purchaseList'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
