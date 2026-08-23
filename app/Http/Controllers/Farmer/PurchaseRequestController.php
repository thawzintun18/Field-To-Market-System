<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\FarmerPaymentMethod;
use App\Models\Purchase_Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseRequestController extends Controller
{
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
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'users',
                'buying__stations.owner_user_id',
                '=',
                'users.id'
            )
            ->where('farmers.user_id', Auth::id())
            ->select(
                'users.name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'farmer__crops.total_quantity',
                'crops.name as crop_name',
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
            ->paginate(5);

        $purchaseRequests->getCollection()->transform(function ($item) {
            $item->farm_size_acre     = $this->enToMmNumber($item->farm_size_acre);
            $item->offered_price      = $this->enToMmNumber($item->offered_price);
            $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
            $item->total_quantity     = $this->enToMmNumber($item->total_quantity);
            $item->paymentAccount     = FarmerPaymentMethod::where(
                'user_id',
                Auth::user()->id
            )
                ->where('status', 'active')
                ->exists();
            return $item;
        });

        // dd($purchaseRequests->toarray());

        return view('farmer.purchase_request.list', compact('purchaseRequests'));

    }

    //select
    public function select(Request $request)
    {

        $purchase_request = Purchase_Request::findOrFail($request->id);

        $purchase_request->status = $request->status;
        $purchase_request->save();

        return response()->json([
            'success' => 'changesuccess',
            'message' => 'ဝယ်ယူတောင်းဆိုချက် အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    //detail
    public function detail($id)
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
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'users',
                'buying__stations.owner_user_id',
                '=',
                'users.id'
            )
            ->where('farmers.user_id', Auth::id())
            ->where('purchase__requests.id', $id)
            ->select(
                'users.name',
                'users.phone',
                'users.profile',
                'users.address as userAddress',
                'users.township as userTownship',
                'users.state_region as userStateRegion',
                'users.latitude as userLatitude',
                'users.longitude as userLongitude',
                'buying__stations.station_name',
                'buying__stations.license_no',
                'buying__stations.address as buyingStationAddress',
                'buying__stations.state_region as buyingStationStateRegion',
                'buying__stations.township as buyingStationTownship',
                'buying__stations.latitude as buyingStationLatitude',
                'buying__stations.longitude as buyingStationLongitude',
                'farmers.farm_size_acre',
                'farmer__crops.total_quantity',
                'crops.name as crop_name',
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
            ->get()
            ->map(function ($item) {
                $item->farm_size_acre     = $this->enToMmNumber($item->farm_size_acre);
                $item->offered_price      = $this->enToMmNumber($item->offered_price);
                $item->phone              = $this->enToMmNumber($item->phone);
                $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
                $item->total_quantity     = $this->enToMmNumber($item->total_quantity);
                return $item;
            });

        // dd($purchaseRequests->toarray());

        return view('farmer.purchase_request.detail', compact('purchaseRequests'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
