<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BrokerPayment;
use App\Models\Buyer;
use App\Models\BuyerOrder;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    //dashboard
    public function buyerDashboard()
    {

        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Check Company / Buyer Role
        |--------------------------------------------------------------------------
        | user_roles.role_id = 3
        |--------------------------------------------------------------------------
        */

        $hasCompanyRole = DB::table('user__roles')
            ->where('user_id', $userId)
            ->where('role_id', 3)
            ->exists();

        if (! $hasCompanyRole) {
            abort(403, 'Unauthorized access.');
        }

        /*
        |--------------------------------------------------------------------------
        | Get Buyer Account
        |--------------------------------------------------------------------------
        */

        $buyer = Buyer::where('user_id', $userId)->first();

        if (! $buyer) {
            abort(404, 'Buyer account not found.');
        }

        $buyerId = $buyer->id;

        /*
        |--------------------------------------------------------------------------
        | Buyer Orders
        |--------------------------------------------------------------------------
        */

        $ordersQuery = BuyerOrder::where('buyer_id', $buyerId);

        $totalOrders = (clone $ordersQuery)->count();

        $totalOrders = $this->enToMmNumber($totalOrders);

        $pendingOrders = (clone $ordersQuery)
            ->where('status', 'pending')
            ->count();

        $pendingOrders = $this->enToMmNumber($pendingOrders);

        $processingOrders = (clone $ordersQuery)
            ->where('status', 'processing')
            ->count();

        $processingOrders = $this->enToMmNumber($processingOrders);

        $partialOrders = (clone $ordersQuery)
            ->where('status', 'partial')
            ->count();

        $partialOrders = $this->enToMmNumber($partialOrders);

        $fulfilledOrders = (clone $ordersQuery)
            ->where('status', 'fulfilled')
            ->count();

        $fulfilledOrders = $this->enToMmNumber($fulfilledOrders);

        $cancelledOrders = (clone $ordersQuery)
            ->where('status', 'cancelled')
            ->count();

        $cancelledOrders = $this->enToMmNumber($cancelledOrders);

        /*
        |--------------------------------------------------------------------------
        | Total Required Quantity
        |--------------------------------------------------------------------------
        */

        $totalRequiredQuantity = (clone $ordersQuery)
            ->sum('quantity_required');

        /*
        |--------------------------------------------------------------------------
        | Invoice Query
        |--------------------------------------------------------------------------
        */

        $invoiceQuery = Invoice::query()
            ->join(
                'buyer_orders',
                'invoices.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select('invoices.*');

        $totalInvoices = (clone $invoiceQuery)->count();

        $totalInvoices = $this->enToMmNumber($totalInvoices);

        /*
        |--------------------------------------------------------------------------
        | Invoice Total
        |--------------------------------------------------------------------------
        */

        $totalInvoiceAmount = (clone $invoiceQuery)
            ->sum('invoices.total_amount');

        $totalInvoiceAmount = $this->enToMmNumber(number_format($totalInvoiceAmount, 0));

        /*
        |--------------------------------------------------------------------------
        | Broker Payments
        |--------------------------------------------------------------------------
        */

        $paymentQuery = BrokerPayment::query()
            ->join(
                'invoices',
                'broker_payments.invoice_id',
                '=',
                'invoices.id'
            )
            ->join(
                'buyer_orders',
                'invoices.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->where('buyer_orders.buyer_id', $buyerId)
            ->select('broker_payments.*');

        $totalPaidAmount = (clone $paymentQuery)
            ->sum('broker_payments.amount');

        $totalPaidAmount = $this->enToMmNumber(number_format($totalPaidAmount));

        /*
        |--------------------------------------------------------------------------
        | Outstanding Amount
        |--------------------------------------------------------------------------
        */

        $outstandingAmount =
        (float) $totalInvoiceAmount - (float) $totalPaidAmount;

        if ($outstandingAmount < 0) {
            $outstandingAmount = 0;
        }

        $outstandingAmount = $this->enToMmNumber(number_format($outstandingAmount, 0));

        /*
        |--------------------------------------------------------------------------
        | Shipment Query
        |--------------------------------------------------------------------------
        */

        // $shipmentQuery = Shipment::query()
        //     ->join(
        //         'buyer_orders',
        //         'shipments.buyer_order_id',
        //         '=',
        //         'buyer_orders.id'
        //     )
        //     ->where('buyer_orders.buyer_id', $buyerId)
        //     ->select('shipments.*');

        // $totalShipments = (clone $shipmentQuery)->count();

        // $totalShipments = $this->enToMmNumber($totalShipments);

        // $pendingShipments = (clone $shipmentQuery)
        //     ->where('shipments.status', 'pending')
        //     ->count();

        // $shippedShipments = (clone $shipmentQuery)
        //     ->where('shipments.status', 'shipped')
        //     ->count();

        // $inTransitShipments = (clone $shipmentQuery)
        //     ->where('shipments.status', 'inTransit')
        //     ->count();

        // $inTransitShipments = $this->enToMmNumber($inTransitShipments);

        // $deliveredShipments = (clone $shipmentQuery)
        //     ->where('shipments.status', 'delivered')
        //     ->count();

        // $deliveredShipments = $this->enToMmNumber($deliveredShipments);

        // $cancelledShipments = (clone $shipmentQuery)
        //     ->where('shipments.status', 'cancelled')
        //     ->count();

        // /*
        // |--------------------------------------------------------------------------
        // | Delivery Fee
        // |--------------------------------------------------------------------------
        // */

        // $totalDeliveryFee = (clone $shipmentQuery)
        //     ->sum('shipments.delivery_fee');

        // /*
        // |--------------------------------------------------------------------------
        // | Total Distance
        // |--------------------------------------------------------------------------
        // */

        // $totalDistance = (clone $shipmentQuery)
        //     ->sum('shipments.distance_km');

        // $totalDistance = $this->enToMmNumber(number_format($totalDistance));

        /*
        |--------------------------------------------------------------------------
        | Recent Orders
        |--------------------------------------------------------------------------
        */

        $recentOrders = BuyerOrder::where('buyer_id', $buyerId)
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required, 0));
                $item->expected_price_range = $this->enToMmNumber(number_format($item->expected_price_range, 0));
                $item->needed_by_date  = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-M-Y'));
                return $item;
            });

        /*
        |--------------------------------------------------------------------------
        | Upcoming Deliveries
        |--------------------------------------------------------------------------
        */

        $upcomingDeliveries = BuyerOrder::where('buyer_id', $buyerId)
            ->whereNotIn('status', ['fulfilled', 'cancelled'])
            ->whereNotNull('needed_by_date')
            ->whereDate(
                'needed_by_date',
                '>=',
                Carbon::today()
            )
            ->orderBy('needed_by_date')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $item->needed_by_date_day   = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d'));
                $item->needed_by_date_month = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('M'));
                $item->quantity_required    = $this->enToMmNumber(number_format($item->quantity_required));
                return $item;
            });

        /*
        |--------------------------------------------------------------------------
        | Monthly Orders
        |--------------------------------------------------------------------------
        */

        $monthlyOrders = BuyerOrder::where('buyer_id', $buyerId)
            ->whereYear('created_at', Carbon::now()->year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Monthly Invoice Amount
        |--------------------------------------------------------------------------
        */

        $monthlyInvoices = Invoice::query()
            ->join(
                'buyer_orders',
                'invoices.buyer_order_id',
                '=',
                'buyer_orders.id'
            )
            ->where('buyer_orders.buyer_id', $buyerId)
            ->whereYear('invoices.issued_at', Carbon::now()->year)
            ->select(
                DB::raw('MONTH(invoices.issued_at) as month'),
                DB::raw('SUM(invoices.total_amount) as total')
            )
            ->groupBy(DB::raw('MONTH(invoices.issued_at)'))
            ->orderBy('month')
            ->get();

        return view('buyer.dashboard.dashboard',
            compact(

                // Buyer
                'buyer',

                // Orders
                'totalOrders',
                'pendingOrders',
                'processingOrders',
                'partialOrders',
                'fulfilledOrders',
                'cancelledOrders',
                'totalRequiredQuantity',

                // Invoice
                'totalInvoices',
                'totalInvoiceAmount',

                // Payment
                'totalPaidAmount',
                'outstandingAmount',

                // // Shipment
                // 'totalShipments',
                // 'pendingShipments',
                // 'shippedShipments',
                // 'inTransitShipments',
                // 'deliveredShipments',
                // 'cancelledShipments',
                // 'totalDeliveryFee',
                // 'totalDistance',

                // Lists
                'recentOrders',
                'upcomingDeliveries',

                // Charts
                'monthlyOrders',
                'monthlyInvoices'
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
