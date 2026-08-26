<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Farmer_Crop;
use App\Models\Harvest;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Purchase_Request;
use App\Models\Quality_Check;
use App\Models\Quality_Grade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PurchaseController extends Controller
{
    //directPage
    public function directPage($id, $purchase_request_id)
    {
        // dd($purchase_request_id);

        // dd($id);

        $farmer_crop = Farmer_Crop::join('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->join('crops', 'farmer__crops.crop_id', 'crops.id')
            ->join('purchase__requests', 'purchase__requests.farmer_crop_id', 'farmer__crops.id')
            ->select('farmer__crops.*', 'purchase__requests.id as purchase_request_id', 'purchase__requests.requested_quantity', 'users.name as farmer_name', 'users.id as user_id', 'farmers.address', 'farmers.state_region', 'farmers.latitude', 'farmers.longitude', 'farmers.image', 'farmers.farm_size_acre', 'crops.name',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        "))
            ->where('farmer__crops.id', $id)
            ->get()
            ->map(function ($item) {
                $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
                $item->farm_size_acre     = $this->enToMmNumber($item->farm_size_acre);
                $item->total_quantity     = $this->enToMmNumber($item->total_quantity);
                $item->planting_date      = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                return $item;
            });

        // dd($farmer_crop[0]->id);

        return view('broker.purchase.create', compact('farmer_crop', 'purchase_request_id'));
    }

    //create
    public function create(Request $request)
    {
        $this->CheckData($request);

        $data = $this->GetData($request);

        // dd($data);

        // Purchase မဖန်တီးခင် Farmer Crop ကိုရှာမယ်
        $farmerCrop = Farmer_Crop::find($data['farmer_crops_id']);

        if (! $farmerCrop) {

            Alert::error(
                'မအောင်မြင်ပါ',
                'Farmer Crop မှတ်တမ်းကို ရှာမတွေ့ပါ။'
            );

            return back()->withInput();
        }

        // =====================================================
// နောက်ဆုံး Harvest Date ကိုရှာမယ်
// =====================================================

        $lastHarvestDate = Harvest::where(
            'farmer_crop_id',
            $data['farmer_crops_id']
        )
            ->max('harvest_date');

// Harvest record မရှိရင် Purchase မလုပ်ခိုင်းဘူး
        if (! $lastHarvestDate) {

            Alert::error(
                'ဝယ်ယူ၍မရပါ',
                'ဤသီးနှံအတွက် ရိတ်သိမ်းမှုမှတ်တမ်း မရှိသေးပါ။'
            );

            return back()->withInput();
        }

// =====================================================
// Purchased Date နဲ့ Last Harvest Date စစ်မယ်
// =====================================================

        $lastHarvestDate = Carbon::parse($lastHarvestDate);
        $purchasedAt     = Carbon::parse($data['purchased_at']);

// Purchased date သည် Last Harvest Date ထက်
// နောက်ကျရမည်
        if ($purchasedAt->lte($lastHarvestDate)) {

            Alert::error(
                'ဝယ်ယူ၍မရပါ',
                'ဝယ်ယူသည့်ရက်သည် နောက်ဆုံးရိတ်သိမ်းသည့်ရက်ထက် နောက်ကျရပါမည်။'
            );

            return back()->withInput();
        }

        // ဝယ်ယူမယ့် quantity က လက်ကျန် quantity ထက်များနေရင်
        if ($data['total_gross_weight'] > $farmerCrop->total_quantity) {

            Alert::error(
                'ဝယ်ယူ၍မရပါ',
                'ဝယ်ယူမည့် ပမာဏသည် လက်ကျန်ပမာဏထက် များနေပါသည်။'
            );

            return back()->withInput();
        }

        // Purchase::create($data);

        $purchase = Purchase::create($data);

        $farmerCrop = Farmer_Crop::find($purchase->farmer_crops_id);

        if ($farmerCrop) {

            $farmerCrop->total_quantity =
            $farmerCrop->total_quantity - $purchase->total_gross_weight;

            if ($farmerCrop->total_quantity == 0) {

                $farmerCrop->status = 'SOLD';
            }

            $farmerCrop->save();

        }

        Alert::success('အောင်မြင်ပါသည်', 'ဝယ်ယူမှုမှတ်တမ်းကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('purchase#list');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'total_gross_weight' => 'required|numeric|min:0',
            'total_deduction'    => 'required|numeric|min:0',
            'price_per_unit'     => 'required|numeric|min:0',
            'purchased_at'       => 'required',
        ]);
    }

    //GetData
    public function GetData($request)
    {
        $net_weight = $request->total_gross_weight - $request->total_deduction;

        $total_amount = $net_weight * $request->price_per_unit;

        return [
            'farmer_crops_id'     => $request->farmer_crop_id,
            'purchase_request_id' => $request->purchase_request_id,
            'total_gross_weight'  => $request->total_gross_weight,
            'total_deduction'     => $request->total_deduction,
            'net_weight'          => $net_weight,
            'price_per_unit'      => $request->price_per_unit,
            'total_amount'        => $total_amount,
            'purchased_at'        => $request->purchased_at,
        ];
    }

    //list
    public function list()
    {

        $purchase = Purchase_Request::leftJoin(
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
            ->where('buying__stations.owner_user_id', Auth::id())
            ->whereNotNull('purchases.id')
            ->select(
                'users.name',
                'crops.id as crop_id',
                'crops.name as crop_name',
                'purchases.id as purchase_id',
                'purchases.net_weight',
                'purchases.total_amount',
                'purchases.purchased_at',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        [
                            'purchases.net_weight',
                            'purchases.total_amount',
                            'purchases.purchased_at',
                            'users.name', 'crops.name'],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->paginate(5);

        $purchase->getCollection()->transform(function ($item) {
            $item->net_weight           = $this->enToMmNumber(number_format($item->net_weight, 0));
            $item->total_amount         = $this->enToMmNumber(number_format($item->total_amount, 0));
            $item->purchased_at         = $this->enToMmNumber(Carbon::parse($item->purchased_at)->format('d-m-Y'));
            $item->already_qualityCheck = Quality_Check::where(
                'purchase_id',
                $item->purchase_id
            )->exists();
            $item->already_qualityGrade = Quality_Grade::where('crop_id', $item->crop_id)
                ->distinct('grade_name')
                ->count('grade_name') == 3;
            $item->already_payment = PurchasePayment::where('purchase_id', $item->purchase_id)->exists();
            return $item;
        });

        // dd($purchase->toArray());

        return view('broker.purchase.list', compact('purchase'));
    }

    //delete
    public function delete($id)
    {

        Purchase::where('id', $id)->delete();

        return back();
    }

    //edit
    public function detail($id)
    {

        $purchase = Purchase_Request::leftJoin(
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
                'buying__stations.owner_user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'purchases',
                'purchase__requests.id',
                '=',
                'purchases.purchase_request_id'
            )
            ->where('purchases.id', $id)
            ->select(
                'users.name',
                'crops.name as crop_name',
                'farmer__crops.id as farmer_crop_id',
                'buying__stations.station_name',
                'purchase__requests.id',
                'purchases.id as purchase_id',
                'purchases.total_gross_weight',
                'purchases.total_deduction',
                'purchases.price_per_unit',
                'purchases.net_weight',
                'purchases.total_amount',
                'purchases.purchased_at',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->get()
            ->map(function ($item) {
                $item->total_gross_weight = $this->enToMmNumber(number_format($item->total_gross_weight, 0));
                $item->total_deduction    = $this->enToMmNumber(number_format($item->total_deduction, 0));
                $item->net_weight         = $this->enToMmNumber(number_format($item->net_weight, 0));
                $item->price_per_unit     = $this->enToMmNumber(number_format($item->price_per_unit, 0));
                $item->total_amount       = $this->enToMmNumber(number_format($item->total_amount, 0));
                $item->purchased_at       = $this->enToMmNumber(Carbon::parse($item->purchased_at)->format('d-m-Y'));
                return $item;
            });

        return view('broker.purchase.detail', compact('purchase'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
