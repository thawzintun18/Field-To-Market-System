<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Buyer;
use App\Models\BuyerOrder;
use App\Models\Buying_Station;
use App\Models\Crop;
use App\Models\Driver;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Purchase_Request;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Warehouse;

class AdminController extends Controller
{
    //adminDashboard
    public function adminDashboard()
    {

        // ==========================================
        // BASIC COUNTS
        // ==========================================

        $totalFarmers = User::leftJoin(
            'user__roles',
            'user__roles.user_id',
            '=',
            'users.id'
        )
            ->where('user__roles.role_id', 1)
            ->count();

        $totalFarmers = $this->enToMmNumber($totalFarmers);

        $totalBuyingStations = Buying_Station::count();

        $totalBuyingStations = $this->enToMmNumber($totalBuyingStations);

        $totalBuyers = Buyer::count();

        $totalBuyers = $this->enToMmNumber($totalBuyers);

        $totalDrivers = Driver::count();

        $totalDrivers = $this->enToMmNumber($totalDrivers);

        $totalCrops = Crop::count();

        $totalBatches = Batch::count();

        $totalBatches = $this->enToMmNumber($totalBatches);

        $totalWarehouses = Warehouse::count();

        $totalWarehouses = $this->enToMmNumber($totalWarehouses);

        $totalShipments = Shipment::count();

        $totalShipments = $this->enToMmNumber($totalShipments);

        // ==========================================
        // PURCHASE REQUEST
        // ==========================================

        $pendingPurchaseRequests = Purchase_Request::where(
            'status',
            'PENDING'
        )->count();

        $pendingPurchaseRequests = $this->enToMmNumber($pendingPurchaseRequests);

        $acceptedPurchaseRequests = Purchase_Request::where(
            'status',
            'ACCEPTED'
        )->count();

        $acceptedPurchaseRequests = $this->enToMmNumber($acceptedPurchaseRequests);

        // ==========================================
        // PURCHASE
        // ==========================================

        $totalPurchases = Purchase::count();

        $totalPurchaseAmount = Purchase::sum(
            'total_amount'
        );

        // ==========================================
        // PAYMENT
        // ==========================================

        $totalPaidAmount = PurchasePayment::sum(
            'paid_amount'
        );

        // ==========================================
        // REMAINING PAYMENT
        // ==========================================

        $remainingPayment =
            $totalPurchaseAmount - $totalPaidAmount;

        // ==========================================
        // BUYER ORDER
        // ==========================================

        $totalBuyerOrders = BuyerOrder::count();

        $pendingBuyerOrders = BuyerOrder::where(
            'status',
            'pending'
        )->count();

        $pendingBuyerOrders = $this->enToMmNumber($pendingBuyerOrders);

        $processingBuyerOrders = BuyerOrder::where(
            'status',
            'processing'
        )->count();

        $processingBuyerOrders = $this->enToMmNumber($processingBuyerOrders);

        $partialBuyerOrders = BuyerOrder::where(
            'status',
            'partial'
        )->count();

        $partialBuyerOrders = $this->enToMmNumber($partialBuyerOrders);

        $totalBuyerOrders = $this->enToMmNumber($totalBuyerOrders);

        $fulfilledBuyerOrders = BuyerOrder::where(
            'status',
            'fulfilled'
        )->count();

        $fulfilledBuyerOrders = $this->enToMmNumber($fulfilledBuyerOrders);

        $cancelledBuyerOrders = BuyerOrder::where(
            'status',
            'cancelled'
        )->count();

        $cancelledBuyerOrders = $this->enToMmNumber($cancelledBuyerOrders);

        // ==========================================
        // PAYMENT STATUS
        // ==========================================

        $partialPayments = PurchasePayment::where(
            'status',
            'partial'
        )->count();

        $partialPayments = $this->enToMmNumber($partialPayments);

        $completePayments = PurchasePayment::where(
            'status',
            'complete'
        )->count();

        $completePayments = $this->enToMmNumber($completePayments);

        // ==========================================
        // MYANMAR NUMBER
        // ==========================================

        $totalPurchaseAmountMM =
        $this->enToMmNumber(
            number_format(
                (float) $totalPurchaseAmount,
                0
            )
        );

        $totalPaidAmountMM =
        $this->enToMmNumber(
            number_format(
                (float) $totalPaidAmount,
                0
            )
        );

        $remainingPaymentMM =
        $this->enToMmNumber(
            number_format(
                (float) $remainingPayment,
                0
            )
        );

        return view('admin.dashboard.dashboard',
            compact(
                'totalFarmers',
                'totalBuyingStations',
                'totalBuyers',
                'totalCrops',
                'totalBatches',
                'totalWarehouses',
                'totalDrivers',
                'totalShipments',

                'pendingPurchaseRequests',
                'acceptedPurchaseRequests',

                'totalPurchases',
                'totalPurchaseAmount',
                'totalPurchaseAmountMM',

                'totalPaidAmount',
                'totalPaidAmountMM',

                'remainingPayment',
                'remainingPaymentMM',

                'totalBuyerOrders',

                'pendingBuyerOrders',
                'processingBuyerOrders',
                'partialBuyerOrders',
                'fulfilledBuyerOrders',
                'cancelledBuyerOrders',

                'partialPayments',
                'completePayments'
            ));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
