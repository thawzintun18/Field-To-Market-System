<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\BuyerOrder;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class InvoiceController extends Controller
{
    //directPage
    public function directPage($id)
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
                'buyer_orders.id',
                'crops.name as crop_name',
                'buyer_orders.quantity_required',
                'buyer_orders.unit',
                'buyer_orders.expected_price_range',
                'buyer_orders.created_at'
            )
            ->orderByDesc('buyer_orders.created_at')
            ->get()
            ->map(function ($item) {
                $item->quantity_required = $this->enToMmNumber($item->quantity_required);

                return $item;
            });

        return view('broker.invoice.create', compact('buyerOrders'));

    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        // dd($data);

        Invoice::create($data);

        Alert::success('အောင်မြင်ပါသည်', 'ငွေတောင်းခံလွှာကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('buyerOrder#detail', $request->buyer_order_id);

    }

    //update
    public function update(Request $request, $id)
    {

        $this->CheckData($request);

        $data = $this->UpdateGetData($request);

        Invoice::where('id', $id)
            ->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'ငွေတောင်းခံလွှာကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('buyerOrder#detail', $request->buyer_order_id);

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'unit_price' => 'required',
            'issued_at'  => 'required',
        ]);
    }

    //UpdateGetData
    private function UpdateGetData($request)
    {

        $buyerOrder = BuyerOrder::findOrFail($request->buyer_order_id);

        $quantity = (float) $buyerOrder->quantity_required;

        $unitPrice = (float) str_replace(',', '', $request->unit_price);

        $total_amount = $quantity * $unitPrice;

        return [
            'unit_price'   => $request->unit_price,
            'total_amount' => $total_amount,
            'issued_at'    => $request->issued_at,
        ];

    }

    //GetData
    private function GetData($request)
    {

        $buyerOrder = BuyerOrder::findOrFail($request->buyer_order_id);

        $quantity = (float) $buyerOrder->quantity_required;

        $unitPrice = (float) str_replace(',', '', $request->unit_price);

        $total_amount = $quantity * $unitPrice;

        return [
            'buyer_order_id' => $request->buyer_order_id,
            'invoice_no'     => 'INV-' . date('Y') . '-' . str_pad(Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'unit_price'     => $request->unit_price,
            'total_amount'   => $total_amount,
            'status'         => 'pending',
            'issued_at'      => $request->issued_at,
        ];
    }

    //edit
    public function edit($id)
    {

        $invoice = Invoice::leftJoin('buyer_orders', 'invoices.buyer_order_id', 'buyer_orders.id')
            ->leftJoin('crops', 'buyer_orders.crop_id', 'crops.id')
            ->where('invoices.id', $id)
            ->select('invoices.id', 'invoices.buyer_order_id', 'crops.name as crop_name', 'buyer_orders.unit', 'buyer_orders.quantity_required', 'invoices.unit_price', 'invoices.issued_at')
            ->first();

        return view('broker.invoice.edit', compact('invoice'));

    }

    //delete
    public function delete($id)
    {

        Invoice::where('id', $id)->delete();

        return back();

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
