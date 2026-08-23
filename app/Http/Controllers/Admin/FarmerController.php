<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crop_Expense;
use App\Models\Farmer;
use App\Models\FarmerPaymentMethod;
use App\Models\Farmer_Crop;
use App\Models\Harvest;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Purchase_Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmerController extends Controller
{
    //accountList
    public function accountList()
    {

        $accountList = User::leftJoin('user__roles', 'users.id', 'user__roles.user_id')
            ->where('user__roles.role_id', 1)
            ->select('users.id', 'users.name', 'users.email', 'users.phone', 'users.profile')
            ->paginate(5);

        $accountList->getCollection()->transform(function ($item) {
            $item->phone = $this->enToMmNumber($item->phone);

            return $item;
        });

        // dd($accountList->toarray());

        return view('admin.farmer.accountList', compact('accountList'));
    }

    //farmList
    public function farmList($id)
    {

        $farmList = Farmer::leftJoin('users', 'farmers.user_id', 'users.id')
            ->where('farmers.user_id', $id)
            ->select(
                'farmers.id',
                'farmers.farm_size_acre',
                'farmers.image as farm_image',
                'farmers.address',
                'farmers.township',
                'farmers.state_region',
                'farmers.latitude',
                'farmers.longitude',
                'users.name',
                'users.id as user_id')
            ->orderBy('farmers.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->latitudeMM     = $this->enToMmNumber($item->latitude);
                $item->longitudeMM    = $this->enToMmNumber($item->longitude);
                $item->farm_size_acre = $this->enToMmNumber($item->farm_size_acre);
                return $item;
            });

        // dd($farmList->toarray());

        return view('admin.farmer.farmList', compact('farmList'));
    }

    //farmerCropList
    public function farmerCropList($farmer_id, $user_id)
    {

        $farmerCropList = Farmer_Crop::leftJoin('farmers', 'farmer__crops.farmer_id', 'farmers.id')
            ->leftJoin('users', 'farmers.user_id', 'users.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->where('farmers.id', $farmer_id)
            ->select(
                'farmer__crops.*',
                'farmers.user_id',
                'farmers.farm_size_acre',
                'crops.name as crop_name',
                'users.name',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->orderBy('farmer__crops.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->farm_size_acre =
                $this->enToMmNumber(
                    number_format(
                        (float) $item->farm_size_acre,
                        0
                    )
                );
                $item->total_quantity         = $this->enToMmNumber($item->total_quantity);
                $item->planting_date          = $this->enToMmNumber(Carbon::parse($item->planting_date)->format('d-m-Y'));
                $item->estimated_harvest_date = $this->enToMmNumber(Carbon::parse($item->estimated_harvest_date)->format('d-m-Y'));
                return $item;
            });

        // dd($farmerCropList->toarray());

        return view('admin.farmer.farmerCropList', compact('farmerCropList', 'farmer_id', 'user_id'));
    }

    //harvestList
    public function harvestList($farmer_id, $user_id)
    {

        $harvestList = Harvest::leftJoin(
            'farmer__crops',
            'harvests.farmer_crop_id',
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
                'farmers',
                'farmer__crops.farmer_id',
                '=',
                'farmers.id'
            )
            ->leftJoin(
                'users',
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->where(
                'farmers.id', $farmer_id
            )
            ->select(
                'harvests.*',
                'farmers.id as farmer_id',
                'farmers.farm_size_acre',
                'farmers.user_id',
                'farmer__crops.id as farmer_crop_id',
                'farmer__crops.total_quantity',
                'crops.name as crop_name',
                'users.name as farmer_name'
            )
            ->orderBy(
                'harvests.harvest_date',
                'desc'
            )
            ->get()
            ->map(function ($item) {

                $item->harvest_date =
                $this->enToMmNumber(
                    Carbon::parse(
                        $item->harvest_date
                    )->format('d-m-Y')
                );

                $item->quantity =
                $this->enToMmNumber(
                    $item->quantity
                );

                $item->farm_size_acre =
                $this->enToMmNumber(
                    number_format(
                        (float) $item->farm_size_acre,
                        0
                    )
                );

                return $item;
            });

        return view('admin.farmer.harvestList', compact('harvestList', 'farmer_id', 'user_id'));

    }

    //cropExpenseList
    public function cropExpenseList($farmer_id, $user_id)
    {
        $cropExpenseList = Crop_Expense::leftJoin(
            'farmer__crops',
            'crop_expenses.farmer_crop_id',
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
                'farmers',
                'farmer__crops.farmer_id',
                '=',
                'farmers.id'
            )
            ->leftJoin(
                'users',
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->where('farmers.id', $farmer_id)
            ->select(
                'crop_expenses.*',
                'farmer__crops.id as farmer_crop_id',
                'farmers.id as farmer_id',
                'farmers.farm_size_acre',
                'farmers.user_id',
                'crops.name as crop_name',
                'users.name as farmer_name'
            )
            ->orderBy(
                'crop_expenses.expense_date',
                'desc'
            )
            ->get()
            ->map(function ($item) {

                if ($item->expense_date) {

                    $item->expense_date = $this->enToMmNumber(
                        Carbon::parse($item->expense_date)->format('d-m-Y')
                    );
                }

                if ($item->farm_size_acre) {

                    $item->farm_size_acre = $this->enToMmNumber(
                        number_format(
                            (float) $item->farm_size_acre,
                            0
                        )
                    );
                }

                $item->amount = $this->enToMmNumber(
                    number_format(
                        (float) $item->amount,
                        0
                    )
                );

                return $item;
            });

        /*
        |--------------------------------------------------------------------------
        | Total Expense
        |--------------------------------------------------------------------------
        */

        $totalExpense = Crop_Expense::leftJoin(
            'farmer__crops',
            'crop_expenses.farmer_crop_id',
            '=',
            'farmer__crops.id'
        )
            ->where(
                'farmer__crops.farmer_id',
                $farmer_id
            )
            ->sum('crop_expenses.amount');

        $totalExpense = $this->enToMmNumber(
            number_format(
                (float) $totalExpense,
                0
            )
        );

        return view(
            'admin.farmer.cropExpenseList',
            compact(
                'cropExpenseList',
                'farmer_id',
                'totalExpense',
                'user_id'
            )
        );
    }

    //purchaseRequestList
    public function purchaseRequestList($farmer_id, $user_id)
    {
        $purchaseRequestList = Purchase_Request::leftJoin(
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
                'users',
                'farmers.user_id',
                '=',
                'users.id'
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
            ->where('farmers.id', $farmer_id)
            ->select(
                'users.name',
                'buying__stations.station_name',
                'farmers.id as farmer_id',
                'farmers.user_id',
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
                $item->farm_size_acre = $this->enToMmNumber(number_format(
                    (float) $item->farm_size_acre,
                    0
                ));
                $item->offered_price      = $this->enToMmNumber($item->offered_price);
                $item->requested_quantity = $this->enToMmNumber($item->requested_quantity);
                $item->total_quantity     = $this->enToMmNumber($item->total_quantity);
                return $item;
            });

        // dd($purchaseRequestList->toarray());

        return view('admin.farmer.purchaseRequestList', compact('purchaseRequestList', 'farmer_id', 'user_id'));

    }

    //purchaseList
    public function purchaseList($farmer_id, $purchase_request_id, $user_id)
    {

        $purchaseList = Purchase::leftJoin(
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
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->where('purchases.purchase_request_id', $purchase_request_id)
            ->select(
                'users.name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'farmers.id as farmer_id',
                'farmers.user_id',
                'crops.name as crop_name',
                'purchase__requests.id',
                'purchases.id as purchase_id',
                'purchases.total_gross_weight',
                'purchases.total_amount',
                'purchases.purchased_at',
                'purchases.total_deduction',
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

                // Myanmar Number
                $item->farm_size_acre     = $this->enToMmNumber(number_format((float) $item->farm_size_acre, 0));
                $item->total_gross_weight = $this->enToMmNumber(number_format((float) $item->total_gross_weight, 0));
                $item->total_amount       = $this->enToMmNumber(number_format((float) $item->total_amount, 0));
                $item->total_deduction    = $this->enToMmNumber(number_format((float) $item->total_deduction, 0));
                $item->purchased_at       = $this->enToMmNumber(
                    Carbon::parse($item->purchased_at)->format('d-m-Y')
                );

                return $item;
            });

        // dd($purchaseList->toarray());

        return view('admin.farmer.purchaseList', compact('purchaseList', 'user_id', 'farmer_id'));

    }

    //farmerPayment
    public function farmerPayment($farmer_id, $purchase_request_id, $user_id, $purchase_id)
    {
        $paymentList = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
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
                'farmers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'farmer_payment_methods',
                'purchase_payments.farmer_payment_method_id',
                '=',
                'farmer_payment_methods.id'
            )
            ->where('purchase_payments.purchase_id', $purchase_id)
            ->select(
                'farmer_payment_methods.method_type',
                'users.name as farmer_name',
                'buying__stations.station_name',
                'farmers.farm_size_acre',
                'crops.name as crop_name',
                'purchases.total_amount',
                'purchase_payments.paid_amount',
                'purchase_payments.sender_name',
                'purchase_payments.sender_account_number',
                'purchase_payments.payment_image',
                'purchase_payments.payment_date',
                'purchase_payments.status'
            )
            ->get()
            ->map(function ($item) {

                $item->sender_account_number = $this->enToMmNumber(
                    $item->sender_account_number
                );

                $item->farm_size_acre = $this->enToMmNumber(
                    number_format((float) $item->farm_size_acre, 0)
                );

                $item->total_amountMM = $this->enToMmNumber(
                    $item->total_amount
                );

                $item->paid_amountMM = $this->enToMmNumber(
                    $item->paid_amount
                );

                $item->payment_date = $this->enToMmNumber(
                    Carbon::parse($item->payment_date)->format('d-m-Y')
                );

                return $item;
            });

// ==========================================
// Total Paid
// ==========================================

        $totalPaid = PurchasePayment::where(
            'purchase_id',
            $purchase_id
        )->sum('paid_amount');

// ==========================================
// Total Amount
// ==========================================

        $totalAmount = $paymentList->first()->total_amount ?? 0;

// ==========================================
// Remaining Amount
// ==========================================

        $remainingAmount = $totalAmount - $totalPaid;

// ==========================================
// Myanmar Number
// ==========================================

        $totalAmountMM = $this->enToMmNumber(number_format((float) $totalAmount, 0));

        $totalPaidMM = $this->enToMmNumber(number_format((float) $totalPaid, 0));

        $remainingAmountMM = $this->enToMmNumber(number_format((float) $remainingAmount, 0));

        return view('admin.farmer.purchasePaymentViewTransation', compact('paymentList', 'farmer_id', 'purchase_request_id', 'user_id', 'purchase_id', 'totalAmountMM', 'remainingAmountMM', 'totalPaidMM'));
    }

    //paymentMethod
    public function paymentMethod($user_id)
    {

        $paymentMethod = FarmerPaymentMethod::leftJoin('users', 'farmer_payment_methods.user_id', 'users.id')
            ->where('farmer_payment_methods.user_id', $user_id)
            ->select(
                'users.name',
                'farmer_payment_methods.id as farmerPaymentMethodId',
                'farmer_payment_methods.method_type',
                'farmer_payment_methods.account_name',
                'farmer_payment_methods.account_number',
                'farmer_payment_methods.status'
            )
            ->get()
            ->map(function ($item) {
                $item->account_number = $this->enToMmNumber($item->account_number);

                return $item;
            });

        return view('admin.farmer.paymentMethod', compact('paymentMethod', 'user_id'));

    }

    public function select(Request $request)
    {

        $farmerPayment = FarmerPaymentMethod::findOrFail($request->id);

        $farmerPayment->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ငွေလက်ခံအကောင့်အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    public function farmerDetail($user_id)
    {

        $farmerDetail = User::leftJoin('user__roles', 'users.id', 'user__roles.user_id')
            ->where('user__roles.role_id', 1)
            ->where('users.id', $user_id)
            ->select('users.id', 'users.name', 'users.email', 'users.phone', 'users.profile', 'users.address', 'users.township', 'users.state_region', 'users.latitude', 'users.longitude')
            ->first();

        if ($farmerDetail) {
            $farmerDetail->phone       = $this->enToMmNumber($farmerDetail->phone);
            $farmerDetail->latitudeMM  = $this->enToMmNumber($farmerDetail->latitude);
            $farmerDetail->longitudeMM = $this->enToMmNumber($farmerDetail->longitude);
        }

        // dd($farmerDetail->toarray());

        return view('admin.farmer.farmerDetail', compact('farmerDetail'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
