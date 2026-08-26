<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Buying_Station;
use App\Models\Crop_Expense;
use App\Models\Farmer;
use App\Models\Farmer_Crop;
use App\Models\PurchasePayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class FarmerController extends Controller
{
    // dashboard
    public function farmerDashboard()
    {
        $totalFarmers = User::leftJoin(
            'user__roles',
            'user__roles.user_id',
            '=',
            'users.id'
        )
            ->where('user__roles.role_id', 1)
            ->count();

        $totalFarmers = $this->enToMmNumber($totalFarmers);

        $station = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->first();

        $buyer = Buyer::where('user_id', Auth::user()->id)
            ->first();

        // =====================================================
        // AUTH USER
        // =====================================================

        $userId = Auth::id();

        // =====================================================
        // GET FARMER
        // users.id = Auth::id()
        // farmers.user_id = users.id
        // =====================================================

        $farmer = Farmer::where(
            'user_id',
            $userId
        )->first();

        // =====================================================
        // FARMER NOT FOUND
        // =====================================================

        if (! $farmer) {

            $totalCrops = $this->enToMmNumber(0);

            $farmSize = 0;

            $farmSizeMM = $this->enToMmNumber('0.0');

            $totalExpense   = 0;
            $totalExpenseMM = $this->enToMmNumber('0');

            $totalIncome   = 0;
            $totalIncomeMM = $this->enToMmNumber('0');

            $profit   = 0;
            $profitMM = $this->enToMmNumber('0');

            $plantedCrops     = $this->enToMmNumber(0);
            $growingCrops     = $this->enToMmNumber(0);
            $readyToSellCrops = $this->enToMmNumber(0);
            $harvestedCrops   = $this->enToMmNumber(0);
            $soldCrops        = $this->enToMmNumber(0);

            $cropDashboard = collect();

            return view(
                'farmer.dashboard.dashboard',
                compact(
                    'station',
                    'buyer',
                    'farmer',
                    'totalFarmers',
                    'totalCrops',

                    'farmSize',
                    'farmSizeMM',

                    'totalExpense',
                    'totalExpenseMM',

                    'totalIncome',
                    'totalIncomeMM',

                    'profit',
                    'profitMM',

                    'plantedCrops',
                    'growingCrops',
                    'readyToSellCrops',
                    'harvestedCrops',
                    'soldCrops',

                    'cropDashboard'
                )
            );
        }

        $farmerId = $farmer->id;

        // =====================================================
        // 1. TOTAL CROPS
        // =====================================================

        $totalCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )->count();

        $totalCrops = $this->enToMmNumber($totalCrops);

        // =====================================================
        // 2. TOTAL FARM SIZE
        //
        // farmers table က လယ်သမားရဲ့
        // စုစုပေါင်း farm size ဖြစ်ပါတယ်။
        // =====================================================

        $totalFarmsize = Farmer::where(
            'user_id',
            $userId
        )->sum('farm_size_acre');

        $farmSize = $totalFarmsize ?? 0;

        // =====================================================
        // 3. TOTAL EXPENSE
        //
        // farmer__crops
        //       ↓
        // crop_expenses
        //
        // ဒီ Farmer ရဲ့ စိုက်ခင်းအားလုံးရဲ့
        // ကုန်ကျစရိတ်
        // =====================================================

        $totalExpense = Crop_Expense::leftJoin(
            'farmer__crops',
            'crop_expenses.farmer_crop_id',
            '=',
            'farmer__crops.id'
        )
            ->where(
                'farmer__crops.farmer_id',
                $farmerId
            )
            ->sum(
                'crop_expenses.amount'
            );

        // =====================================================
        // 4. TOTAL INCOME
        //
        // farmer__crops
        //       ↓
        // purchases
        //       ↓
        // purchase_payments
        //
        // ဒီ Farmer ရဲ့ စိုက်ခင်းတွေကနေ
        // ရရှိထားတဲ့ payment
        // =====================================================

        $totalIncome = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'farmer__crops',
                'purchases.farmer_crops_id',
                '=',
                'farmer__crops.id'
            )
            ->where(
                'farmer__crops.farmer_id',
                $farmerId
            )
            ->sum(
                'purchase_payments.paid_amount'
            );

        // =====================================================
        // 5. PROFIT / LOSS
        // =====================================================

        $profit = $totalIncome - $totalExpense;

        // =====================================================
        // 6. CROP STATUS
        // =====================================================

        $plantedCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )
            ->where(
                'status',
                'PLANTED'
            )
            ->count();

        $plantedCrops = $this->enToMmNumber($plantedCrops);

        $growingCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )
            ->where(
                'status',
                'GROWING'
            )
            ->count();

        $growingCrops = $this->enToMmNumber($growingCrops);

        $readyToSellCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )
            ->where(
                'status',
                'READY_TO_SELL'
            )
            ->count();

        $readyToSellCrops = $this->enToMmNumber($readyToSellCrops);

        $harvestedCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )
            ->where(
                'status',
                'HARVESTED'
            )
            ->count();

        $harvestedCrops = $this->enToMmNumber($harvestedCrops);

        $soldCrops = Farmer_Crop::where(
            'farmer_id',
            $farmerId
        )
            ->where(
                'status',
                'SOLD'
            )
            ->count();

        $soldCrops = $this->enToMmNumber($soldCrops);

        // =====================================================
        // 7. CROP-WISE DASHBOARD
        //
        // စိုက်ခင်းတစ်ခင်းချင်းစီအတွက်
        //
        // - Crop Name
        // - Expense
        // - Income
        // - Profit
        // - Status
        //
        // =====================================================

        $farmerIds = Farmer::where(
            'user_id',
            Auth::user()->id
        )->pluck('id');

        $cropDashboard = Farmer_Crop::leftJoin(
            'crops',
            'farmer__crops.crop_id',
            '=',
            'crops.id'
        )
            ->whereIn(
                'farmer__crops.farmer_id',
                $farmerIds
            )
            ->select(
                'farmer__crops.id',
                'farmer__crops.farmer_id',
                'farmer__crops.crop_id',
                'farmer__crops.planting_date',
                'farmer__crops.estimated_harvest_date',
                'farmer__crops.total_quantity',
                'farmer__crops.status',
                'crops.name as crop_name'
            )
            ->get()
            ->map(function ($item) {

                if ($item->planting_date) {
                    $item->planting_date = $this->enToMmNumber(
                        Carbon::parse($item->planting_date)
                            ->format('d-m-Y')
                    );
                }

                if ($item->estimated_harvest_date) {
                    $item->estimated_harvest_date = $this->enToMmNumber(
                        Carbon::parse($item->estimated_harvest_date)
                            ->format('d-m-Y')
                    );
                }

                return $item;
            });

        // =====================================================
        // CALCULATE EACH CROP EXPENSE + INCOME
        // =====================================================

        $cropDashboard = $cropDashboard->map(
            function ($crop) {

                // ---------------------------------------------
                // EXPENSE
                // ---------------------------------------------

                $crop->total_expense = Crop_Expense::where(
                    'farmer_crop_id',
                    $crop->id
                )->sum('amount');

                // ---------------------------------------------
                // INCOME
                // ---------------------------------------------

                $crop->total_income = PurchasePayment::leftJoin(
                    'purchases',
                    'purchase_payments.purchase_id',
                    '=',
                    'purchases.id'
                )
                    ->where(
                        'purchases.farmer_crops_id',
                        $crop->id
                    )
                    ->sum(
                        'purchase_payments.paid_amount'
                    );

                // ---------------------------------------------
                // PROFIT / LOSS
                // ---------------------------------------------

                $crop->profit =
                $crop->total_income -
                $crop->total_expense;

                // ---------------------------------------------
                // MYANMAR NUMBER
                // ---------------------------------------------

                $crop->total_expenseMM =
                $this->enToMmNumber(
                    number_format(
                        (float) $crop->total_expense,
                        0
                    )
                );

                $crop->total_incomeMM =
                $this->enToMmNumber(
                    number_format(
                        (float) $crop->total_income,
                        0
                    )
                );

                $crop->profitMM =
                $this->enToMmNumber(
                    number_format(
                        (float) $crop->profit,
                        0
                    )
                );

                return $crop;
            }
        );

        // =====================================================
        // MYANMAR NUMBERS
        // =====================================================

        $farmSizeMM = $this->enToMmNumber(
            number_format(
                (float) $farmSize,
                1
            )
        );

        $totalExpenseMM = $this->enToMmNumber(
            number_format(
                (float) $totalExpense,
                0
            )
        );

        $totalIncomeMM = $this->enToMmNumber(
            number_format(
                (float) $totalIncome,
                0
            )
        );

        $profitMM = $this->enToMmNumber(
            number_format(
                (float) $profit,
                0
            )
        );

        return view('farmer.dashboard.dashboard',
            compact('station',
                'buyer',
                'farmer',
                'totalFarmers',
                'totalCrops',

                'farmSize',
                'farmSizeMM',

                'totalExpense',
                'totalExpenseMM',

                'totalIncome',
                'totalIncomeMM',

                'profit',
                'profitMM',

                'plantedCrops',
                'growingCrops',
                'readyToSellCrops',
                'harvestedCrops',
                'soldCrops',

                'cropDashboard'
            )
        );

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
