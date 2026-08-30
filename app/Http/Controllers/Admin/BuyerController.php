<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\BuyerOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    /**
     * =========================================================
     * ADMIN - BUYER ACCOUNT LIST
     * =========================================================
     */
    public function accountList(Request $request)
    {
        $query = Buyer::query()
            ->leftJoin('users', 'buyers.user_id', '=', 'users.id')
            ->select(
                'buyers.id',
                'buyers.user_id',
                'buyers.business_name',
                'buyers.license_no',
                'buyers.phone',
                'buyers.address',
                'buyers.township',
                'buyers.state_region',
                'buyers.latitude',
                'buyers.longitude',
                'buyers.status',

                'users.name',
                'users.email'
            );

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('buyers.business_name', 'like', "%{$search}%")
                    ->orWhere('buyers.license_no', 'like', "%{$search}%")
                    ->orWhere('buyers.phone', 'like', "%{$search}%")
                    ->orWhere('buyers.township', 'like', "%{$search}%")
                    ->orWhere('buyers.state_region', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'buyers.status',
                $request->status
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Latest First
        |--------------------------------------------------------------------------
        */

        $buyerList = $query
            ->orderByDesc('buyers.id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.buyer.accountList',
            compact('buyerList')
        );
    }

    public function orderList(Request $request, $buyer_id = null)
    {
        $query = BuyerOrder::query()
            ->leftJoin('buyers', 'buyer_orders.buyer_id', '=', 'buyers.id')
            ->leftJoin('users', 'buyers.user_id', '=', 'users.id')
            ->leftJoin('crops', 'buyer_orders.crop_id', '=', 'crops.id')
            ->select(
                'buyer_orders.*',
                'buyers.business_name',
                'buyers.phone',
                'users.name',
                'users.email',
                'crops.name as crop_name'
            );

        if ($buyer_id) {
            $query->where(
                'buyer_orders.buyer_id',
                $buyer_id
            );
        }

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('buyers.business_name', 'like', "%{$search}%")
                    ->orWhere('crops.name', 'like', "%{$search}%")
                    ->orWhere('buyer_orders.address', 'like', "%{$search}%")
                    ->orWhere('buyer_orders.township', 'like', "%{$search}%");

            });
        }

        // Status
        if ($request->filled('status')) {

            $query->where(
                'buyer_orders.status',
                $request->status
            );

        }

        $orderList = $query
            ->orderByDesc('buyer_orders.id')
            ->get();

        $totalOrders = $orderList->count();

        $pendingOrders = $orderList
            ->where('status', 'pending')
            ->count();

        $approvedOrders = $orderList
            ->whereIn('status', ['approved', 'accepted'])
            ->count();

        $completedOrders = $orderList
            ->whereIn('status', ['completed', 'delivered'])
            ->count();

        return view(
            'admin.buyer.orderList',
            compact(
                'orderList',
                'totalOrders',
                'pendingOrders',
                'approvedOrders',
                'completedOrders'
            )
        );
    }

    public function orderDetail($id)
    {
        $order = DB::table('buyer_orders')

            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )

            ->leftJoin(
                'users as buyer_users',
                'buyers.user_id',
                '=',
                'buyer_users.id'
            )

            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )

            ->leftJoin(
                'users as broker_users',
                'buying__stations.owner_user_id',
                '=',
                'broker_users.id'
            )

            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )

            ->select(

                // =========================
                // ORDER
                // =========================

                'buyer_orders.id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.quality_requirement',

                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',

                'buyer_orders.latitude',
                'buyer_orders.longitude',

                'buyer_orders.needed_by_date',
                'buyer_orders.status',
                'buyer_orders.created_at',


                // =========================
                // BUYER
                // =========================

                'buyers.id as buyer_id',
                'buyers.business_name',
                'buyers.license_no as buyer_license_no',
                'buyers.phone as buyer_phone',

                'buyer_users.name as buyer_name',
                'buyer_users.email as buyer_email',


                // =========================
                // BROKER
                // =========================

                'buying__stations.id as broker_id',
                'buying__stations.station_name',
                'buying__stations.license_no as broker_license_no',

                'broker_users.name as broker_name',
                'broker_users.email as broker_email',


                // =========================
                // CROP
                // =========================

                'crops.name as crop_name'
            )

            ->where(
                'buyer_orders.id',
                $id
            )

            ->first();


        if (!$order) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'ဝယ်ယူရန်တောင်းဆိုချက် မတွေ့ရှိပါ။'
                );
        }


        return view(
            'admin.buyer.orderDetail',
            compact('order')
        );
    }

    public function accountDetail($user_id)
    {
        $buyer = Buyer::query()
            ->leftJoin('users', 'buyers.user_id', '=', 'users.id')
            ->select(
                'buyers.id',
                'buyers.user_id',
                'buyers.business_name',
                'buyers.license_no',
                'buyers.phone',
                'buyers.address',
                'buyers.township',
                'buyers.state_region',
                'buyers.latitude',
                'buyers.longitude',
                'buyers.status',

                'users.name',
                'users.email'
            )
            ->where('buyers.user_id', $user_id)
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Buyer Orders
        |--------------------------------------------------------------------------
        */

        $orderList = BuyerOrder::query()
            ->leftJoin('crops', 'buyer_orders.crop_id', '=', 'crops.id')
            ->select(
                'buyer_orders.id',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.quality_requirement',
                'buyer_orders.address',
                'buyer_orders.township',
                'buyer_orders.state_region',
                'buyer_orders.needed_by_date',
                'buyer_orders.status',
                'crops.name as crop_name'
            )
            ->where(
                'buyer_orders.buyer_id',
                $buyer->id
            )
            ->orderByDesc('buyer_orders.id')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Order Statistics
        |--------------------------------------------------------------------------
        */

        $totalOrders = $orderList->count();

        $pendingOrders = $orderList
            ->where('status', 'pending')
            ->count();

        $activeOrders = $orderList
            ->whereIn(
                'status',
                ['approved', 'accepted', 'processing']
            )
            ->count();

        $completedOrders = $orderList
            ->whereIn(
                'status',
                ['completed', 'delivered']
            )
            ->count();


        return view(
            'admin.buyer.accountDetail',
            compact(
                'buyer',
                'orderList',
                'totalOrders',
                'pendingOrders',
                'activeOrders',
                'completedOrders'
            )
        );
    }

    /**
     * =========================================================
     * ADMIN - CHANGE BUYER STATUS
     * =========================================================
     */
    public function changeStatus(Request $request)
    {
        $request->validate([
            'id'     => 'required|exists:buyers,id',
            'status' => 'required|in:pending,active,approved,suspended,rejected,closed',
        ]);

        $buyer = Buyer::findOrFail($request->id);

        $buyer->status = $request->status;

        $buyer->save();

        return response()->json([
            'success' => true,
            'message' => 'Buyer Account Status ပြောင်းလဲပြီးပါပြီ။',
            'status'  => $buyer->status,
        ]);
    }
}
