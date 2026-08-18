<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\BrokerPayment;
use App\Models\BuyerOrder;
use App\Models\Buying_Station;
use App\Models\Purchase_Request;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BrokerController extends Controller
{
    //brokerDashboard
    public function brokerDashboard()
    {

        // =========================================================
        // AUTH USER
        // =========================================================

        $userId = Auth::id();

        $hasBrokerRole = DB::table('user__roles')
            ->where('user_id', $userId)
            ->where('role_id', 2)
            ->exists();

        if (! $hasBrokerRole) {

            abort(403);

        }

        $buyingStation = Buying_Station::where(
            'owner_user_id',
            $userId
        )->first();

        if (! $buyingStation) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'အဝယ်ဒိုင်အချက်အလက် မတွေ့ပါ။'
                );

        }

        $brokerId = $buyingStation->id;

        // =========================================================
        // 1. TOTAL INCOME
        //
        // broker_payments
        //      ↓
        // invoices
        //      ↓
        // buyer_orders
        //      ↓
        // broker_id
        //
        // =========================================================

        $totalIncome = BrokerPayment::leftJoin(
            'invoices',
            'broker_payments.invoice_id',
            '=',
            'invoices.id'
        )
            ->leftJoin(
                'buyer_orders',
                'invoices.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->where(
                'buyer_orders.broker_id',
                $brokerId
            )
            ->sum(
                'broker_payments.amount'
            );

        // =========================================================
        // 2. TOTAL EXPENSE
        //
        // purchase_payments
        //      ↓
        // purchases
        //      ↓
        // purchase_requests
        //      ↓
        // broker_id
        //
        // =========================================================

        $totalExpense = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'purchase__requests',
                'purchases.purchase_request_id',
                '=',
                'purchase__requests.id'
            )
            ->where(
                'purchase__requests.broker_id',
                $brokerId
            )
            ->sum(
                'purchase_payments.paid_amount'
            );

        // =========================================================
        // 3. PROFIT
        // =========================================================

        $profit =  $totalIncome - $totalExpense;

        // =========================================================
        // 4. BUYER ORDERS
        // =========================================================

        $totalBuyerOrders = BuyerOrder::where(
            'broker_id',
            $brokerId
        )->count();

        $totalBuyerOrders = $this->enToMmNumber($totalBuyerOrders);

        $pendingBuyerOrders = BuyerOrder::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'pending'
            )
            ->count();

        $pendingBuyerOrders = $this->enToMmNumber($pendingBuyerOrders);

        $processingBuyerOrders = BuyerOrder::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'processing'
            )
            ->count();

        $processingBuyerOrders = $this->enToMmNumber($processingBuyerOrders);

        $partialBuyerOrders = BuyerOrder::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'partial'
            )
            ->count();

        $partialBuyerOrders = $this->enToMmNumber($partialBuyerOrders);

        $fulfilledBuyerOrders = BuyerOrder::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'fulfilled'
            )
            ->count();

        $fulfilledBuyerOrders = $this->enToMmNumber($fulfilledBuyerOrders);

        // =========================================================
        // 5. PURCHASE REQUEST
        // =========================================================

        $totalPurchaseRequests = Purchase_Request::where(
            'broker_id',
            $brokerId
        )->count();

        $totalPurchaseRequests = $this->enToMmNumber($totalPurchaseRequests);

        $pendingPurchaseRequests = Purchase_Request::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'PENDING'
            )
            ->count();

        $pendingPurchaseRequests = $this->enToMmNumber($pendingPurchaseRequests);

        $acceptedPurchaseRequests = Purchase_Request::where(
            'broker_id',
            $brokerId
        )
            ->where(
                'status',
                'ACCEPTED'
            )
            ->count();

        $acceptedPurchaseRequests = $this->enToMmNumber($acceptedPurchaseRequests);

        // =========================================================
        // 6. PURCHASE
        // =========================================================

        $totalPurchases = Purchase::leftJoin(
            'purchase__requests',
            'purchases.purchase_request_id',
            '=',
            'purchase__requests.id'
        )
            ->where(
                'purchase__requests.broker_id',
                $brokerId
            )
            ->count();

        $totalPurchases = $this->enToMmNumber($totalPurchases);

        // =========================================================
        // 7. PAYMENT STATUS
        // =========================================================

        $partialPayments = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'purchase__requests',
                'purchases.purchase_request_id',
                '=',
                'purchase__requests.id'
            )
            ->where(
                'purchase__requests.broker_id',
                $brokerId
            )
            ->where(
                'purchase_payments.status',
                'partial'
            )
            ->count();

        $partialPayments = $this->enToMmNumber($partialPayments);

        

        $completePayments = PurchasePayment::leftJoin(
            'purchases',
            'purchase_payments.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'purchase__requests',
                'purchases.purchase_request_id',
                '=',
                'purchase__requests.id'
            )
            ->where(
                'purchase__requests.broker_id',
                $brokerId
            )
            ->where(
                'purchase_payments.status',
                'complete'
            )
            ->count();

        $completePayments = $this->enToMmNumber($completePayments);

        $totalPurchase = (float) $partialPayments + (float) $completePayments;

        $totalPurchase = $this->enToMmNumber($totalPurchase);

        // =========================================================
        // 8. MYANMAR NUMBERS
        // =========================================================

        $totalIncomeMM = $this->enToMmNumber(
            number_format(
                (float) $totalIncome,
                0
            )
        );

        $totalExpenseMM = $this->enToMmNumber(
            number_format(
                (float) $totalExpense,
                0
            )
        );

        $profitMM = $this->enToMmNumber(
            number_format(
                (float) $profit,
                0
            )
        );

        return view('broker.dashboard.dashboard',
            compact(

                'buyingStation',

                'totalIncome',
                'totalIncomeMM',

                'totalExpense',
                'totalExpenseMM',

                'profit',
                'profitMM',

                'totalBuyerOrders',
                'pendingBuyerOrders',
                'processingBuyerOrders',
                'partialBuyerOrders',
                'fulfilledBuyerOrders',

                'totalPurchaseRequests',
                'pendingPurchaseRequests',
                'acceptedPurchaseRequests',

                'totalPurchases',
                'totalPurchase',

                'partialPayments',
                'completePayments'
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
