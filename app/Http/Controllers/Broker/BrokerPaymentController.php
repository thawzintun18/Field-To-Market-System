<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\BrokerPayment;
use App\Models\Invoice;
use Carbon\Carbon;

class BrokerPaymentController extends Controller
{
    //list
    public function list($id)
    {

        $brokerPayment = BrokerPayment::leftJoin(
            'broker_payment_methods',
            'broker_payments.broker_payment_method_id',
            '=',
            'broker_payment_methods.id'
        )
            ->where('broker_payments.invoice_id', $id)
            ->select(
                'broker_payment_methods.method_type',
                'broker_payment_methods.account_name',
                'broker_payment_methods.account_number',
                'broker_payments.amount',
                'broker_payments.receipt_image',
                'broker_payments.paid_at'
            )
            ->orderBy('broker_payments.created_at', 'desc')
            ->paginate(5);

        $brokerPayment->getCollection()->transform(function ($item) {
            $item->account_number = $this->enToMmNumber(number_format($item->account_number, 0));
            $item->amount         = $this->enToMmNumber(number_format($item->amount, 0));
            $item->paid_at        = $this->enToMmNumber(
                Carbon::parse($item->paid_at)->format('d-m-Y')
            );

            return $item;
        });

        // Invoice
        $invoice = Invoice::findOrFail($id);

        // Total Paid
        $totalPaid = BrokerPayment::where('invoice_id', $id)
            ->sum('amount');

        // Remaining Amount
        $remainAmount = $invoice->total_amount - $totalPaid;

        $buyer_order_id = Invoice::where('id' , $id)->value('buyer_order_id');

        // dd($brokerPayment->toArray());

        return view('broker.brokerPayment.list' , compact('brokerPayment' , 'remainAmount' , 'buyer_order_id'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
