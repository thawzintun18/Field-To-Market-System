<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    //list
    public function list()
    {

        $purchase = Purchase::leftJoin(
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
                'buying__stations.owner_user_id',
                '=',
                'users.id'
            )
            ->where('farmers.user_id', Auth::id())
            ->select(
                'users.name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'crops.name as crop_name',
                'purchase__requests.id',
                'purchases.id as purchase_id',
                'purchases.total_gross_weight',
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
            ->paginate(5);

        $purchase->getCollection()->transform(function ($item) {

            // Purchase တစ်ခုအတွက် စုစုပေါင်းပေးချေပြီးငွေ
            $paidAmount = PurchasePayment::where('purchase_id', $item->purchase_id)
                ->sum('paid_amount');

            // Status တွက်ခြင်း
            if ($paidAmount == 0) {
                $item->payment_status = 'unpaid';
            } elseif ($paidAmount < $item->total_amount) {
                $item->payment_status = 'partial';
            } else {
                $item->payment_status = 'completed';
            }

            $item->paid_amount      = $paidAmount;
            $item->remaining_amount = $item->total_amount - $paidAmount;

            // Myanmar Number
            $item->farm_size_acre     = $this->enToMmNumber($item->farm_size_acre);
            $item->total_gross_weight = $this->enToMmNumber($item->total_gross_weight);
            $item->total_amount       = $this->enToMmNumber($item->total_amount);
            $item->paid_amount        = $this->enToMmNumber($item->paid_amount);
            $item->remaining_amount   = $this->enToMmNumber($item->remaining_amount);
            $item->purchased_at       = $this->enToMmNumber(
                Carbon::parse($item->purchased_at)->format('d-m-Y')
            );

            return $item;
        });

        // dd($purchase->toarray());

        return view('farmer.purchase.list', compact('purchase'));
    }

    //detail
    public function detail($id)
    {

        $purchase = Purchase::leftJoin(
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
                'buying__stations.owner_user_id',
                '=',
                'users.id'
            )
            ->where('farmers.user_id', Auth::id())
            ->where('purchases.id' , $id)
            ->select(
                'users.name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'crops.name as crop_name',
                'purchase__requests.id',
                'purchases.id as purchase_id',
                'purchases.total_gross_weight',
                'purchases.total_amount',
                'purchases.purchased_at',
                'purchases.total_deduction',
                'purchases.net_weight',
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

        $purchase->getCollection()->transform(function ($item) {

            // Purchase တစ်ခုအတွက် စုစုပေါင်းပေးချေပြီးငွေ
            $paidAmount = PurchasePayment::where('purchase_id', $item->purchase_id)
                ->sum('paid_amount');

            // Status တွက်ခြင်း
            if ($paidAmount == 0) {
                $item->payment_status = 'unpaid';
            } elseif ($paidAmount < $item->total_amount) {
                $item->payment_status = 'partial';
            } else {
                $item->payment_status = 'completed';
            }

            $item->paid_amount      = $paidAmount;
            $item->remaining_amount = $item->total_amount - $paidAmount;

            // Myanmar Number
            $item->farm_size_acre     = $this->enToMmNumber($item->farm_size_acre);
            $item->total_gross_weight = $this->enToMmNumber($item->total_gross_weight);
            $item->total_amount       = $this->enToMmNumber($item->total_amount);
            $item->total_deduction       = $this->enToMmNumber($item->total_deduction);
            $item->net_weight       = $this->enToMmNumber($item->net_weight);
            $item->paid_amount        = $this->enToMmNumber($item->paid_amount);
            $item->remaining_amount   = $this->enToMmNumber($item->remaining_amount);
            $item->purchased_at       = $this->enToMmNumber(
                Carbon::parse($item->purchased_at)->format('d-m-Y')
            );

            return $item;
        });

        return view('farmer.purchase.detail', compact('purchase'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
