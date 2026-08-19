<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\BrokerPaymentMethod;
use App\Models\BuyerOrder;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerOrderController extends Controller
{
    //list
    public function list()
    {

        $buyerOrders = BuyerOrder::leftJoin(
            'buyers',
            'buyer_orders.buyer_id',
            '=',
            'buyers.id'
        )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin('invoices', 'buyer_orders.id', '=', 'invoices.buyer_order_id')
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('buying__stations.owner_user_id', Auth::id())
            ->select(
                'buyer_orders.id as buyer_order_id',
                'buyers.business_name',
                'crops.name as crop_name',
                'buyer_orders.quality_requirement',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.status',
                'invoices.id as invoices_id'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->paginate(5);

        $buyerOrders->getCollection()->transform(function ($item) {

            $item->quantity_required    = $this->enToMmNumber( number_format($item->quantity_required , 0) );
            $item->expected_price_range = $this->enToMmNumber( number_format($item->expected_price_range , 0) );

            return $item;
        });

        // dd($buyerOrders->toArray());

        return view('broker.buyerOrder.list', compact('buyerOrders'));

    }

    //select
    public function select(Request $request)
    {

        $buyerOrder = BuyerOrder::findOrFail($request->id);

        $allowedTransitions = [
            'pending'    => ['processing', 'cancelled'],
            'processing' => ['partial', 'cancelled'],
            'partial'    => ['fulfilled'],
            'fulfilled'  => [],
            'cancelled'  => [],
        ];

        if (! in_array($request->status, $allowedTransitions[$buyerOrder->status])) {
            return response()->json([
                'success' => false,
                'message' => 'ဤအခြေအနေသို့ ပြောင်းလဲ၍ မရပါ။',
            ], 422);
        }

        $buyerOrder->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ဝယ်ယူအော်ဒါ အခြေအနေကို အောင်မြင်စွာ ပြောင်းလဲပြီးပါပြီ။',
        ]);

    }

    //detail
    public function detail($id)
    {

        $buyerOrders = BuyerOrder::leftJoin(
            'buyers',
            'buyer_orders.buyer_id',
            '=',
            'buyers.id'
        )
            ->leftJoin(
                'users',
                'buyers.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'buying__stations',
                'buyer_orders.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'crops',
                'buyer_orders.crop_id',
                '=',
                'crops.id'
            )
            ->where('buying__stations.owner_user_id', Auth::id())
            ->where('buyer_orders.id', $id)
            ->select(
                'buying__stations.id as broker_id',
                'users.phone',
                // 'buyer_orders.id',
                'buyers.business_name',
                'crops.name as crop_name',
                'buyer_orders.*'
                // 'buyer_orders.quality_requirement',
                // 'buyer_orders.quantity_required',
                // 'buyer_orders.unit',
                // 'buyer_orders.expected_price_range',
                // 'buyer_orders.status',
                // 'buyer_orders.delivery_city',
                // 'buyer_orders.delivery_location',
                // 'buyer_orders.needed_by_date'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->get()
            ->map(function ($item) {

                $item->phone                = $this->enToMmNumber($item->phone);
                $item->quantity_required    = $this->enToMmNumber( number_format($item->quantity_required) );
                $item->expected_price_range = $this->enToMmNumber( number_format($item->expected_price_range) );
                $item->needed_by_date       = $this->enToMmNumber(Carbon::parse($item->needed_by_date)->format('d-m-Y'));
                return $item;
            });


        $invoice = Invoice::where('buyer_order_id', $id)
            ->orderByDesc('created_at')
            ->paginate(5);

        $invoice->getCollection()->transform(function ($item) {
            $item->unit_price   = $this->enToMmNumber( number_format($item->unit_price , 0) );
            $item->total_amount = $this->enToMmNumber( number_format($item->total_amount , 0) );
            $item->issued_at    = $this->enToMmNumber(Carbon::parse($item->issued_at)->format('d-m-Y'));
            return $item;
        });

        $brokerId = $buyerOrders->first()->broker_id;

        // $buyer_order_id = $buyerOrders->first()->id;

        $buyer_invoice = Invoice::where('buyer_order_id' , $id)->exists();
        // dd($buyer_invoice);
        $hasPaymentMethod = BrokerPaymentMethod::where('broker_id', $brokerId)
            ->where('status', 'active')
            ->exists();
        // dd($hasPaymentMethod);

        $unit = BuyerOrder::where('id', $id)->value('unit');

        return view('broker.buyerOrder.detail', compact('buyerOrders', 'invoice', 'unit' , 'hasPaymentMethod' , 'buyer_invoice'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
