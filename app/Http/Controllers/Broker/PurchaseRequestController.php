<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Buying_Station;
use App\Models\Farmer_Crop;
use App\Models\Harvest;
use App\Models\Purchase;
use App\Models\Purchase_Request;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PurchaseRequestController extends Controller
{

    //farmer_crop_list
    public function farmer_crop_list()
    {

        $farmer_crop = Farmer_Crop::join('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->join('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.*', 'users.name as farmer_name','users.phone as farmer_phone', 'users.id as user_id', 'farmers.farm_size_acre', 'crops.name',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        "))
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        ['farmer__crops.total_quantity', 'users.name', 'farmers.farm_size_acre', 'crops.name'],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->paginate(5);

        $farmer_crop->getCollection()->transform(function ($item) {
            $item->farmer_total_quantity = $item->total_quantity;
            $item->farmer_phone = $this->enToMmNumber($item->farmer_phone);
            $item->farm_size_acre        = $this->enToMmNumber($item->farm_size_acre);
            $item->total_quantity        = $this->enToMmNumber($item->total_quantity);
            return $item;
        });

        return view('broker.purchase_request.farmer_crop', compact('farmer_crop'));
    }

    //farmer_crop_detail
    public function farmer_crop_detail($id)
    {

        $farmer_crop = Farmer_Crop::join('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->join('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.*', 'users.name as farmer_name','users.phone as farmer_phone', 'users.email', 'users.id as user_id', 'users.latitude as userLatitude', 'users.longitude as userLongitude'
                , 'users.address as userAddress', 'users.township as userTownship', 'users.state_region as userStateRegion', 'users.profile as userImage',
                'farmers.address as farmerAddress', 'farmers.township as farmerTownship', 'farmers.state_region as farmerStateRegion', 'farmers.latitude as farmerLatitude', 'farmers.longitude as farmerLongitude', 'farmers.image as farmImage', 'farmers.farm_size_acre', 'crops.name',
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
                $item->userLatitudeMM    = $this->enToMmNumber($item->userLatitude);
                $item->userLongitudeMM   = $this->enToMmNumber($item->userLongitude);
                $item->farmerLatitudeMM  = $this->enToMmNumber($item->farmerLatitude);
                $item->farmer_phone = $this->enToMmNumber($item->farmer_phone);
                $item->farmerLongitudeMM = $this->enToMmNumber($item->farmerLongitude);

                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                $item->total_quantity = $this->enToMmNumber($item->total_quantity);
                $item->planting_date  = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                return $item;
            });

        // dd($farmer_crop->toarray());

        $harvest = Harvest::leftJoin('farmer__crops', 'harvests.farmer_crop_id', '=', 'farmer__crops.id')
            ->select('harvests.harvest_date', 'harvests.quantity', 'harvests.unit', 'harvests.notes', 'farmer__crops.total_quantity')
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

        return view('broker.purchase_request.farmer_crop_detail', compact('farmer_crop', 'harvest'));
    }

    //directPage
    public function directPage($id)
    {

        $farmer_crop_id = Farmer_Crop::where('id', $id)->value('id');

        $broker_id = Buying_Station::where('owner_user_id', Auth::user()->id)->value('id');

        $farmer_crop = Farmer_Crop::join('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->join('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.*', 'users.name as farmer_name', 'users.id as user_id', 'farmers.address', 'farmers.state_region', 'farmers.latitude', 'farmers.longitude', 'farmers.image', 'farmers.farm_size_acre', 'crops.name',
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
                $item->latitude       = $this->enToMmNumber($item->latitude);
                $item->longitude      = $this->enToMmNumber($item->longitude);
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                $item->total_quantity = $this->enToMmNumber($item->total_quantity);
                $item->planting_date  = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                return $item;
            });

        return view('broker.purchase_request.create', compact('farmer_crop_id', 'farmer_crop', 'broker_id'));
    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        Purchase_Request::create($data);

        Alert::success('အောင်မြင်ပါသည်', 'ဝယ်ယူရန် တောင်းဆိုချက်ကို အောင်မြင်စွာ တင်သွင်းပြီးပါပြီ။');

        return to_route('purchase_request#list');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'offered_price'      => 'required|numeric|min:0',
            'requested_quantity' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {

                    $totalQuantity = Farmer_Crop::where('id', $request->farmer_crop_id)
                        ->value('total_quantity');

                    if ($value > $totalQuantity) {
                        $fail('ဝယ်ယူလိုသော အရေအတွက်သည် ကျန်ရှိသော သီးနှံအရေအတွက်ထက် မများရပါ။');
                    }

                    // $totalQuantity = Farmer_Crop::find($request->farmer_crop_id)->total_quantity;

                    // $requested = Purchase_Request::where('farmer_crop_id', $request->farmer_crop_id)
                    //     ->whereIn('status', ['PENDING', 'ACCEPTED'])
                    //     ->sum('requested_quantity');

                    // $remaining = $totalQuantity - $requested;

                    // if ($request->requested_quantity > $remaining) {
                    //     $fail("လက်ကျန်ပမာဏ {$remaining} ထက် မကျော်လွန်ရပါ။");
                    // }

                },
            ],
        ]);
    }

    //GetData
    private function GetData($request)
    {
        return [
            'farmer_crop_id'     => $request->farmer_crop_id,
            'broker_id'          => $request->broker_id,
            'offered_price'      => $request->offered_price,
            'requested_quantity' => $request->requested_quantity,
            'status'             => 'PENDING',
        ];
    }

    //list
    public function list()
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
            ->where('buying__stations.owner_user_id', Auth::user()->id)
            ->select(
                'users.name',
                'buying__stations.owner_user_id',
                'crops.name as crop_name',
                'farmer__crops.id as farmer_crop_id',
                'purchase__requests.id',
                'purchase__requests.broker_id',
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
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        [
                            'purchase__requests.offered_price',
                            'purchase__requests.requested_quantity'
                            , 'users.name', 'crops.name'],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->paginate(5);

        $purchaseRequests->getCollection()->transform(function ($item) {
            $item->offered_price      = $this->enToMmNumber($item->offered_price);
            $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
            $item->already_purchase   = Purchase::where(
                'purchase_request_id',
                $item->id
            )->exists();
            return $item;
        });

        // dd($purchaseRequests[0]['unit']);

        return view('broker.purchase_request.list', compact('purchaseRequests'));
    }

    //delete
    public function delete($id)
    {

        Purchase_Request::where('id', $id)->delete();

        return back();
    }

    //edit
    public function edit($id)
    {

        $purchaseRequests = Purchase_Request::where('id', $id)
            ->first();

        $farmer_crop = Farmer_Crop::join('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->join('users', 'farmers.user_id', '=', 'users.id')
            ->join('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('farmer__crops.*', 'users.name as farmer_name', 'users.id as user_id', 'farmers.address', 'farmers.region', 'farmers.latitude', 'farmers.longitude', 'farmers.image', 'farmers.farm_size_acre', 'crops.name',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        "))
            ->where('farmer__crops.id', $purchaseRequests->farmer_crop_id)
            ->get()
            ->map(function ($item) {
                $item->latitude       = $this->enToMmNumber($item->latitude);
                $item->longitude      = $this->enToMmNumber($item->longitude);
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                $item->total_quantity = $this->enToMmNumber($item->total_quantity);
                $item->planting_date  = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                return $item;
            });

        return view('broker.purchase_request.edit', compact('farmer_crop', 'purchaseRequests'));

    }

    //update
    public function update(Request $request, $id)
    {

        $this->UpdateCheckData($request);

        $data = $this->UpdateGetData($request);

        Purchase_Request::where('id', $id)
            ->update($data);

        Alert::success('Success Title', 'ဝယ်ယူတောင်းဆိုမှုအချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('purchase_request#list');

    }

    //UpdateCheckData
    private function UpdateCheckData($request)
    {
        $request->validate([
            'offered_price'      => 'required|numeric|min:0',
            'requested_quantity' => 'required|numeric|min:0',
        ]);
    }

    //UpdateGetData
    private function UpdateGetData($request)
    {
        return [
            'offered_price'      => $request->offered_price,
            'requested_quantity' => $request->requested_quantity,
        ];
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
