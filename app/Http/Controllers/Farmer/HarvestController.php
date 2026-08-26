<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Farmer_Crop;
use App\Models\Harvest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class HarvestController extends Controller
{
    //directPage
    public function directPage($id)
    {

        $farmer_crop_id = Farmer_Crop::where('id', $id)->value('id');

        $harvest = Harvest::where('farmer_crop_id', $farmer_crop_id)->first();

        $farmerCrop = Farmer_Crop::findOrFail($farmer_crop_id);

        // ရိတ်သိမ်းစာရင်း ထပ်ထည့်ခွင့်မရှိတော့သော Status များ
        if (in_array($farmerCrop->status, [
            'READY_TO_SELL',
            'SOLD',
            'CANCELLED',
        ])) {

            return redirect()
                ->back()
                ->with('error', 'ဤသီးနှံသည် ဝယ်ယူနိုင်သောအခြေအနေသို့ ရောက်ရှိပြီးဖြစ်သောကြောင့် ရိတ်သိမ်းစာရင်း ထပ်မံထည့်သွင်း၍ မရတော့ပါ။');
        }

        return view('farmer.harvest.create', compact('farmer_crop_id', 'harvest'));
    }

    //create
    public function create(Request $request, $farmer_crop_id)
    {

        // Farmer Crop ရှိ/မရှိ စစ်ခြင်း
        $farmerCrop = Farmer_Crop::find($farmer_crop_id);

        if (! $farmerCrop) {
            Alert::error(
                'Error',
                'သီးနှံအချက်အလက် မတွေ့ရှိပါ။'
            );

            return back();

        }

// Validation
        $this->CheckData($request);

/*
    |--------------------------------------------------------------------------
    | Estimated Harvest Date
    |--------------------------------------------------------------------------
    */

        $estimatedHarvestDate = Carbon::parse(
            $farmerCrop->estimated_harvest_date
        );

        $harvestDate = Carbon::parse(
            $request->harvest_date
        );

// အနည်းဆုံး 7 ရက်စောနိုင်
        $minimumHarvestDate = $estimatedHarvestDate->copy()->subDays(7);

// အများဆုံး 30 ရက်နောက်ကျနိုင်
        $maximumHarvestDate = $estimatedHarvestDate->copy()->addDays(30);

/*
    |--------------------------------------------------------------------------
    | Harvest Date Validation
    |--------------------------------------------------------------------------
    */

        if (
            $harvestDate->lt($minimumHarvestDate) ||
            $harvestDate->gt($maximumHarvestDate)
        ) {

            Alert::error(
                'ရိတ်သိမ်းရက် မမှန်ကန်ပါ',
                'ရိတ်သိမ်းရက်သည် ခန့်မှန်းရိတ်သိမ်းရက်ထက် ၇ ရက်ထက်ပို၍ စော၍မရပါ၊ ၃၀ ရက်ထက်ပို၍ နောက်ကျ၍မရပါ။'
            );

            return back()->withInput();

        }

/*
    |--------------------------------------------------------------------------
    | Create Harvest
    |--------------------------------------------------------------------------
    */

        $data = $this->GetData($request);

        Harvest::create($data);

/*
    |--------------------------------------------------------------------------
    | Update Total Quantity
    |--------------------------------------------------------------------------
    */

        $totalQuantity = Harvest::where(
            'farmer_crop_id',
            $farmer_crop_id
        )->sum('quantity');

        Farmer_Crop::where('id', $farmer_crop_id)
            ->update([
                'total_quantity' => $totalQuantity,
            ]);

        Alert::success(
            'Success Title',
            'ရိတ်သိမ်းမှု အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။'
        );

        return redirect()->route(
            'harvest#list',
            $farmer_crop_id
        );

    }

    //update
    public function update(Request $request, $id)
    {
        // လက်ရှိ Harvest ကိုရှာခြင်း
        $harvest = Harvest::find($id);

        if (! $harvest) {

            Alert::error(
                'Error',
                'ရိတ်သိမ်းမှုအချက်အလက် မတွေ့ရှိပါ။'
            );

            return back();
        }

        // Farmer Crop ID
        $farmer_crop_id = $harvest->farmer_crop_id;

        // Farmer Crop ကိုရှာခြင်း
        $farmerCrop = Farmer_Crop::find($farmer_crop_id);

        if (! $farmerCrop) {

            Alert::error(
                'Error',
                'သီးနှံအချက်အလက် မတွေ့ရှိပါ။'
            );

            return back();
        }

        // Normal validation
        $this->UpdateCheckData($request);

        /*
    |--------------------------------------------------------------------------
    | Estimated Harvest Date
    |--------------------------------------------------------------------------
    */

        $estimatedHarvestDate = Carbon::parse(
            $farmerCrop->estimated_harvest_date
        );

        $harvestDate = Carbon::parse(
            $request->harvest_date
        );

        // ခန့်မှန်းရိတ်သိမ်းရက်ထက် 7 ရက်အထိ စောနိုင်
        $minimumHarvestDate = $estimatedHarvestDate
            ->copy()
            ->subDays(7);

        // ခန့်မှန်းရိတ်သိမ်းရက်ထက် 30 ရက်အထိ နောက်ကျနိုင်
        $maximumHarvestDate = $estimatedHarvestDate
            ->copy()
            ->addDays(30);

        /*
    |--------------------------------------------------------------------------
    | Harvest Date Validation
    |--------------------------------------------------------------------------
    */

        if (
            $harvestDate->lt($minimumHarvestDate) ||
            $harvestDate->gt($maximumHarvestDate)
        ) {

            Alert::error(
                'ရိတ်သိမ်းရက် မမှန်ကန်ပါ',
                'ရိတ်သိမ်းရက်သည် ခန့်မှန်းရိတ်သိမ်းရက်ထက် ၇ ရက်ထက်ပို၍ စော၍မရပါ၊ ၃၀ ရက်ထက်ပို၍ နောက်ကျ၍မရပါ။'
            );

            return back()->withInput();
        }

        /*
    |--------------------------------------------------------------------------
    | Update Data
    |--------------------------------------------------------------------------
    */

        $data = $this->GetData($request);

        if (empty($request->unit)) {
            unset($data['unit']);
        }

        Harvest::where('id', $id)
            ->update($data);

        /*
    |--------------------------------------------------------------------------
    | Update Unit
    |--------------------------------------------------------------------------
    */

        if (! empty($request->unit)) {

            Harvest::where('farmer_crop_id', $farmer_crop_id)
                ->update([
                    'unit' => $request->unit,
                ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Recalculate Total Quantity
    |--------------------------------------------------------------------------
    */

        $totalQuantity = Harvest::where(
            'farmer_crop_id',
            $farmer_crop_id
        )->sum('quantity');

        Farmer_Crop::where('id', $farmer_crop_id)
            ->update([
                'total_quantity' => $totalQuantity,
            ]);

        /*
            |--------------------------------------------------------------------------
        | Success Alert
        |--------------------------------------------------------------------------
    */

        Alert::success(
            'Success Title',
            'သီးနှံရိတ်သိမ်းမှုအချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။'
        );

        return redirect()->route(
            'harvest#list',
            $farmer_crop_id
        );
    }

    //CheckData
    private function CheckData($request)
    {

        $request->validate([
            'harvest_date' => 'required',
            'qty'          => 'required',
            'unit'         => 'required',
            'note'         => 'required',
        ]);

    }

    //UpdateCheckData
    private function UpdateCheckData($request)
    {
        $request->validate([
            'harvest_date' => 'required',
            'qty'          => 'required',
            'unit'         => 'nullable|in:basket,viss,kg,ton',
            'note'         => 'required',
        ]);
    }

    //GetData
    private function GetData($request)
    {

        return [
            'farmer_crop_id' => $request->farmer_crop_id,
            'harvest_date'   => $request->harvest_date,
            'quantity'       => $request->qty,
            'unit'           => $request->unit,
            'notes'          => $request->note,
        ];

    }

    //list
    public function list($id)
    {
        $farmer_crop_id = Farmer_Crop::where('id', $id)->value('id');

        // $harvest = Harvest::leftJoin('farmer__crops', 'harvests.farmer_crop_id', 'farmer__crops.id')
        //     ->select('harvests.*', 'farmer__crops.total_quantity')
        //     ->where('harvests.farmer_crop_id', $id)
        //     ->paginate(5)
        //     ->map(function ($item) {
        //         $item->total_quantity = $this->enToMmNumber($item->total_quantity);
        //         $item->quantity       = $this->enToMmNumber($item->quantity);
        //         $item->harvest_date   = $this->enToMmNumber(Carbon::parse($item->harvest_date)->format('d-m-Y'));
        //         return $item;
        //     });

        $harvest = Harvest::leftJoin('farmer__crops', 'harvests.farmer_crop_id', '=', 'farmer__crops.id')
            ->select('harvests.*', 'farmer__crops.total_quantity')
            ->where('harvests.farmer_crop_id', $id)
            ->paginate(5);

        $harvest->getCollection()->transform(function ($item) {
            $item->total_quantity = $this->enToMmNumber($item->total_quantity);
            $item->quantity       = $this->enToMmNumber($item->quantity);
            $item->harvest_date   = $this->enToMmNumber(
                Carbon::parse($item->harvest_date)->format('d-m-Y')
            );

            return $item;
        });

        $farmer_crop = Farmer_Crop::leftJoin('farmers', 'farmer__crops.farmer_id', 'farmers.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->leftJoin('harvests', 'farmer__crops.id', 'harvests.farmer_crop_id')
            ->select('farmer__crops.*', 'farmers.farm_size_acre', 'crops.name', 'harvests.unit')
            ->where('farmer__crops.id', $farmer_crop_id)
            ->get()
            ->map(function ($item) {
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                $item->total_quantity = $this->enToMmNumber($item->total_quantity);
                return $item;
            });

        // dd($farmer_crop);

        return view('farmer.harvest.list', compact('farmer_crop_id', 'harvest', 'farmer_crop'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

    //delete
    public function delete($id)
    {

        $harvest = Harvest::findOrFail($id);

        $farmerCropId = $harvest->farmer_crop_id;

        $harvest->delete();

        $totalQuantity = Harvest::where('farmer_crop_id', $farmerCropId)
            ->sum('quantity');

        Farmer_Crop::where('id', $farmerCropId)
            ->update([
                'total_quantity' => $totalQuantity,
            ]);

        return back();

    }

    //edit
    public function edit($id)
    {

        $harvest = Harvest::where('id', $id)
            ->first();

        return view('farmer.harvest.edit', compact('harvest'));

    }

}
