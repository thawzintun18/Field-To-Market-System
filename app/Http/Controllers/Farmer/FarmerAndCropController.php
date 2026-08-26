<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Crop_Expense;
use App\Models\Farmer;
use App\Models\Farmer_Crop;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class FarmerAndCropController extends Controller
{
    //directPage
    public function directPage(Request $request)
    {
        $selected_farmer_id = $request->farmer_id;

        $farmer = Farmer::select('id', 'farm_size_acre')
            ->where('user_id', Auth::user()->id)
            ->get()
            ->map(function ($item) {
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                return $item;
            });

        // dd($farmer);

        $crop = Crop::select('id', 'name')->get();

        return view('farmer.farmer_crop.create', compact('farmer', 'crop', 'selected_farmer_id'));
    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        $plantingDate = Carbon::parse($request->planting_date);
        $harvestDate  = Carbon::parse($request->harvest_date);

        $minimumHarvestDate = $plantingDate->copy()->addMonths(2);

        if ($harvestDate->lt($minimumHarvestDate)) {
            return back()
                ->withInput()
                ->withErrors([
                    'estimated_harvest_date' =>
                    'ခန့်မှန်းရိတ်သိမ်းရက်သည် စိုက်ပျိုးသည့်ရက်မှ အနည်းဆုံး ၂ လကြာပြီးမှ ဖြစ်ရပါမည်။',
                ]);
        }

        Farmer_Crop::create($data);

        Alert::success('Success Title', 'သီးနှံစိုက်ပျိုးမှု အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return to_route('farmer-crop#list');

    }

    //update
    public function update(Request $request, $id)
    {
        // dd($request->toArray());

        $this->UpdateCheckData($request);

        // dd($request->toArray());

        $Updatedata = $this->UpdateGetData($request);

        // dd($Updatedata);

        Farmer_Crop::where('id', $id)
            ->update($Updatedata);

        Alert::success('Success Title', 'သီးနှံစိုက်ပျိုးမှုအချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('farmer-crop#list');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'farmer_id'     => 'required',
            'crop_id'       => 'required',
            'planting_date' => 'required|date',
            'harvest_date'  => 'required|date',
        ]);
    }

    //UpdateCheckData
    private function UpdateCheckData($request)
    {
        // dd($request->toArray());

        $request->validate([
            'crop_id'       => 'required',
            'planting_date' => 'required',
            'harvest_date'  => 'required',
        ]);
    }

    //GetData
    private function GetData($request)
    {
        return [
            'farmer_id'              => $request->farmer_id,
            'crop_id'                => $request->crop_id,
            'planting_date'          => $request->planting_date,
            'estimated_harvest_date' => $request->harvest_date,
            'status'                 => 'PLANTED',
        ];
    }

    //UpdateGetData
    private function UpdateGetData($request)
    {
        return [
            'crop_id'                => $request->crop_id,
            'planting_date'          => $request->planting_date,
            'estimated_harvest_date' => $request->harvest_date,
            'total_quantity'         => $request->total_quantity,
        ];
    }

    //list
    public function list(Request $request)
    {
        $farmer_id = Farmer::where('user_id', Auth::user()->id)
            ->value('id');

        $query = Farmer_Crop::leftJoin('farmers', 'farmer__crops.farmer_id', 'farmers.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.*', 'farmers.user_id', 'farmers.farm_size_acre', 'farmers.image', 'crops.name')
            ->where('farmers.user_id', Auth::user()->id);

        if ($request->filled('farmer_id')) {
            $query->where('farmer__crops.farmer_id', $request->farmer_id);
        }

        $FarmerCrop = $query->get()
            ->map(function ($item) {
                $item->farm_size_acre         = $this->enToMmNumber($item->farm_size_acre);
                $item->planting_date          = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                $item->estimated_harvest_date = $this->enToMmNumber(Carbon::parse($item->estimated_harvest_date)->format('d-m-Y'));
                return $item;
            });

        $farmer = Farmer::select('id', 'farm_size_acre')
            ->where('user_id', Auth::user()->id)
            ->get()
            ->map(function ($item) {
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                return $item;
            });

        return view('farmer.farmer_crop.list', compact('FarmerCrop', 'farmer'));
    }

    //detail
    public function detail($id)
    {

        $farmer_crop = Farmer_Crop::leftJoin(
            'farmers',
            'farmer__crops.farmer_id',
            'farmers.id'
        )

            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                'crops.id'
            )

            ->leftJoin(
                'harvests',
                'farmer__crops.id',
                'harvests.farmer_crop_id'
            )

            ->select(

                'farmer__crops.id',

                'farmer__crops.planting_date',

                'farmer__crops.estimated_harvest_date',

                'farmer__crops.total_quantity',

                'farmer__crops.status',

                'farmers.farm_size_acre',

                'farmers.image',

                'farmers.latitude',

                'farmers.longitude',

                'crops.name',

                'harvests.unit'

            )

            ->where(
                'farmer__crops.id',
                $id
            )

            ->first();

        if ($farmer_crop) {

            $farmer_crop->farm_size_acre =
            $this->enToMmNumber(
                $farmer_crop->farm_size_acre
            );

            $farmer_crop->latitude =
            $this->enToMmNumber(
                $farmer_crop->latitude
            );

            $farmer_crop->longitude =
            $this->enToMmNumber(
                $farmer_crop->longitude
            );

            $farmer_crop->total_quantity =
            $this->enToMmNumber(
                $farmer_crop->total_quantity
            );

            $farmer_crop->planting_date =
            $this->enToMmNumber(
                Carbon::parse(
                    $farmer_crop->planting_date
                )->format('d-m-Y')
            );

            $farmer_crop->estimated_harvest_date =
            $this->enToMmNumber(
                Carbon::parse(
                    $farmer_crop->estimated_harvest_date
                )->format('d-m-Y')
            );
        }

        $cropExpense = Crop_Expense::where('farmer_crop_id', $id)
            ->select(
                'id',
                'farmer_crop_id',
                'expense_type',
                'description',
                'amount',
                'expense_date',
                'receipt_image'
            )
            ->get();

        $cropExpense->transform(function ($item) {

            $item->amount = $this->enToMmNumber(
                number_format(
                    (float) $item->amount,
                    0
                )
            );

            $item->expense_date = $this->enToMmNumber(
                Carbon::parse(
                    $item->expense_date
                )->format('d-m-Y')
            );

            return $item;
        });

        $totalExpense = Crop_Expense::where(
            'farmer_crop_id',
            $id
        )->sum('amount');

        $totalExpense = $this->enToMmNumber(
            number_format(
                (float) $totalExpense,
                0
            )
        );

        // dd($totalExpense);

        return view('farmer.farmer_crop.detail', compact('farmer_crop', 'cropExpense', 'totalExpense'));

    }

    //select
    public function select(Request $request)
    {

        $farmerCrop = Farmer_Crop::findOrFail($request->id);

        $allowedTransitions = [
            'PLANTED'       => ['GROWING', 'CANCELLED'],
            'GROWING'       => ['HARVESTED', 'CANCELLED'],
            'HARVESTED'     => ['READY_TO_SELL', 'CANCELLED'],
            'READY_TO_SELL' => ['SOLD', 'CANCELLED'],
            'SOLD'          => [],
            'CANCELLED'     => [],
        ];

        if (! isset($allowedTransitions[$farmerCrop->status]) ||
            ! in_array($request->status, $allowedTransitions[$farmerCrop->status])) {

            return response()->json([
                'success' => false,
                'message' => 'ဤအခြေအနေသို့ ပြောင်းလဲ၍ မရပါ။',
            ], 422);
        }

        $farmerCrop->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'သီးနှံအခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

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

        Farmer_Crop::where('id', $id)->delete();

        return back();

    }

    //edit
    public function edit($id)
    {

        $farmer_crop = Farmer_Crop::where('farmer__crops.id', $id)
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.id', 'farmer__crops.crop_id', 'farmer__crops.planting_date', 'farmer__crops.estimated_harvest_date', 'farmer__crops.total_quantity', 'crops.name')
            ->get();
        // dd($farmer_crop->toarray());
        $crop = Crop::select('id', 'name')->get();

        return view('farmer.farmer_crop.edit', compact('farmer_crop', 'crop'));
    }
}
