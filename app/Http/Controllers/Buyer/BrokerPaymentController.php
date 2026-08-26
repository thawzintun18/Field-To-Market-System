<?php
namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BrokerPayment;
use App\Models\BrokerPaymentMethod;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BrokerPaymentController extends Controller
{
    //directPage
    public function directPage($broker_id, $buyer_order_id)
    {

        $invoice = Invoice::where('buyer_order_id', $buyer_order_id)
            ->select('id', 'total_amount', 'created_at')
            ->first();

        $method_type = BrokerPaymentMethod::where('broker_id', $broker_id)
            ->select('method_type', 'id')
            ->distinct()
            ->get();

        // Already paid amount
        $paidAmount = BrokerPayment::where('invoice_id', $invoice->id)
            ->sum('amount');

        // Remaining amount
        $remainingAmount = $invoice->total_amount - $paidAmount;

        return view('buyer.brokerPayment.create', compact('buyer_order_id', 'method_type', 'invoice', 'broker_id', 'remainingAmount'));

    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        if ($request->hasFile('my_receipt_image')) {
            $fileName = uniqid() . $request->file('my_receipt_image')->getClientOriginalName();
            $request->file('my_receipt_image')->move(public_path() . '/ReceiptImage/', $fileName);
            $data['receipt_image'] = $fileName;
        }

        $invoice = Invoice::find($request->invoice_id);

        if ($invoice) {
            if ((float) $request->amount >= (float) $invoice->total_amount) {
                $invoice->update([
                    'status' => 'paid',
                ]);
            } else {
                $invoice->update([
                    'status' => 'partial_paid',
                ]);
            }
        }

        // dd($invoice->buyer_order_id);
        BrokerPayment::create($data);

        Alert::success('အောင်မြင်ပါသည်', 'ငွေပေးချေမှုကို အောင်မြင်စွာ ဖန်တီးပြီးပါပြီ။');

        return to_route('buyer-order#detail', $invoice->buyer_order_id);

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'amount'            => [
                'required',
                'numeric',
                'min:0',
                'max:' . Invoice::find($request->invoice_id)->total_amount,
            ],
            'my_account_name'   => 'required',
            'my_account_number' => 'required',
            'my_receipt_image'  => 'required|file|mimes:jpg,jpeg,png,svg',
            'paid_at'           => 'required',

        ]);
    }

    //GetData
    private function GetData($request)
    {

        return [
            'invoice_id'               => $request->invoice_id,
            'broker_payment_method_id' => $request->broker_payment_method_id,
            'amount'                   => $request->amount,
            'account_name'             => $request->my_account_name,
            'account_number'           => $request->my_account_number,
            'paid_at'                  => $request->paid_at,
        ];
    }

    //accountName
    public function accountName(Request $request)
    {

        $data = BrokerPaymentMethod::where('broker_id', $request->broker_id)
            ->where('method_type', $request->method_type)
            ->where('status', 'active')
            ->select('id', 'account_name')
            ->get();

        return response()->json($data);

    }

    //accountNumber
    public function accountNumber(Request $request)
    {
        $account = BrokerPaymentMethod::where('broker_id', $request->broker_id)
            ->where('id', $request->broker_payment_method_id)
            ->select('account_number')
            ->first();

        return response()->json($account);

    }

    //list
    public function paymentlist()
    {

        $brokerPayment = BrokerPayment::leftJoin(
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
            ->leftJoin(
                'buyers',
                'buyer_orders.buyer_id',
                '=',
                'buyers.id'
            )
            ->leftJoin(
                'broker_payment_methods',
                'broker_payments.broker_payment_method_id',
                '=',
                'broker_payment_methods.id'
            )
            ->where('buyers.user_id', Auth::user()->id)
            ->select(
                'broker_payment_methods.method_type',
                'broker_payment_methods.account_name as receive_acc_name',
                'broker_payment_methods.account_number as receive_acc_number',
                'invoices.invoice_no',
                'broker_payments.account_name',
                'broker_payments.account_number',
                'broker_payments.amount',
                'broker_payments.receipt_image',
                'broker_payments.paid_at'
            )
            ->paginate(5);

        $brokerPayment->getCollection()->transform(function ($item) {
            $item->amount  = $this->enToMmNumber(number_format($item->amount, 0));
            $item->paid_at = $this->enToMmNumber(Carbon::parse($item->paid_at)->format('d-m-Y'));
            return $item;
        });
        // dd($brokerPayment->toarray());

        return view('buyer.brokerPayment.list', compact('brokerPayment'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
