<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\FarmerPaymentMethod;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PurchasePaymentController extends Controller
{
    public function showPage($id)
    {
        $purchase = Purchase::findOrFail($id);

        $total_amountMM = $this->enToMmNumber(number_format($purchase->total_amount));

        $paidAmount = PurchasePayment::where('purchase_id', $id)->sum('paid_amount');

        $paidAmountMM = $this->enToMmNumber(number_format($paidAmount));

        $remainingAmount = $purchase->total_amount - $paidAmount;

        $remainingAmountMM = $this->enToMmNumber(number_format($remainingAmount));

        $paymentHistory = PurchasePayment::leftJoin(
            'farmer_payment_methods',
            'purchase_payments.farmer_payment_method_id',
            '=',
            'farmer_payment_methods.id'
        )
            ->select(
                'purchase_payments.id',
                'purchase_payments.paid_amount',
                'purchase_payments.payment_image',
                'purchase_payments.payment_date',
                'farmer_payment_methods.method_type',
                'farmer_payment_methods.account_name',
                'farmer_payment_methods.account_number'
            )
            ->where('purchase_payments.purchase_id', $id)
            ->orderBy('purchase_payments.created_at', 'desc')
            ->paginate(5);

        $paymentHistory->getCollection()->transform(function ($item) {
            $item->account_number = $this->enToMmNumber($item->account_number);
            $item->paid_amount    = $this->enToMmNumber(number_format($item->paid_amount, 0));
            $item->payment_date   = $this->enToMmNumber(Carbon::parse($item->payment_date)->format('d-m-Y'));

            return $item;
        });

        // dd($paymentHistory->toArray());

        return view('broker.purchase_payment.showPurchasePaymentList', compact(
            'purchase',
            'paidAmount',
            'remainingAmount',
            'remainingAmountMM',
            'total_amountMM',
            'paidAmountMM',
            'paymentHistory'
        ));
    }

    public function directPage($id)
    {
        $purchase            = Purchase::findOrFail($id);
        $farmerPaymentMethod = FarmerPaymentMethod::where('status', 'active')->get();
        $paidAmount          = PurchasePayment::where('purchase_id', $id)->sum('paid_amount');

        // dd($purchase->toArray());
        return view('broker.purchase_payment.create', compact('purchase', 'farmerPaymentMethod', 'paidAmount'));
    }

    public function create(Request $request)
    {

        $this->checkData($request);

        $data = $this->getData($request);

        // =====================================================
// Purchase ကိုရှာမယ်
// =====================================================

        $purchase = Purchase::find($data['purchase_id']);

        if (! $purchase) {

            Alert::error(
                'မအောင်မြင်ပါ',
                'ဝယ်ယူမှုမှတ်တမ်းကို ရှာမတွေ့ပါ။'
            );

            return back()->withInput();
        }

// =====================================================
// Payment Date နှင့် Purchase Date စစ်မယ်
// =====================================================

        $purchaseDate = Carbon::parse($purchase->purchased_at);
        $paymentDate  = Carbon::parse($data['payment_date']);

        // Payment Date သည် Purchase Date ထက် ငယ်လို့မရ
        if ($paymentDate->lt($purchaseDate)) {

            Alert::error(
                'ငွေပေးချေလို့မရပါ',
                'ငွေပေးချေသည့်ရက်သည် ဝယ်ယူသည့်ရက်ထက် မစောရပါ။'
            );

            return back()->withInput();
        }

        if (($data['total_amount']) - ($data['paid_amount']) != 0) {
            $data['status'] = 'partial';
        } else {
            $data['status'] = 'complete';
        }

        PurchasePayment::create($data);

        Alert::success(
            'အောင်မြင်ပါသည်',
            'ဝယ်ယူမှုကို အောင်မြင်စွာ ငွေပေးချေပြီးပါပြီ။'
        );

        return to_route('purchase#list');
    }

    private function checkData(Request $request)
    {
        // dd($request->toarray());
        $request->validate([
            'purchaseId'            => 'required|exists:purchases,id',

            'totalAmount'           => 'required|numeric|min:0',

            'paidAmount'            => [
                'required',
                'numeric',
                'min:0.01',
                'lte:totalAmount',
            ],

            'farmerPaymentMethodId' => [
                'required',
                'exists:farmer_payment_methods,id',
            ],

            'senderName'            => 'required|string|max:255',

            'senderAccountNumber'   => 'required|string|max:100',

            'receiverAccountNumber' => 'required|string|max:100',

            'paymentDate'           => 'required|date',

            'paymentImage'          => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
            ],
        ], [

            'purchaseId.required'            => 'ဝယ်ယူမှုကို ရွေးချယ်ပေးပါ။',
            'purchaseId.exists'              => 'ဝယ်ယူမှုမှတ်တမ်း မတွေ့ပါ။',

            'totalAmount.required'           => 'ပေးချေရန်ကျန်ငွေ လိုအပ်ပါသည်။',
            'totalAmount.numeric'            => 'ပမာဏသည် နံပါတ်ဖြစ်ရပါမည်။',

            'paidAmount.required'            => 'ပေးချေမည့်ပမာဏ ထည့်ပေးပါ။',
            'paidAmount.numeric'             => 'ပေးချေမည့်ပမာဏသည် နံပါတ်ဖြစ်ရပါမည်။',
            'paidAmount.min'                 => 'ပေးချေမည့်ပမာဏသည် 0 ထက်ကြီးရပါမည်။',
            'paidAmount.lte'                 => 'ပေးချေမည့်ပမာဏသည် ကျန်ရှိသောပမာဏထက် မများရပါ။',

            'farmerPaymentMethod.required'   => 'ငွေပေးချေမှုစနစ် ရွေးချယ်ပေးပါ။',
            'farmerPaymentMethod.exists'     => 'ငွေပေးချေမှုစနစ် မတွေ့ပါ။',

            'senderName.required'            => 'လွှဲပေးသူအမည် ထည့်ပေးပါ။',

            'senderAccountNumber.required'   =>
            'လွှဲပေးသူဖုန်းနံပါတ် / Account Number ထည့်ပေးပါ။',

            'receiverAccountNumber.required' =>
            'ငွေလက်ခံသူ Account Number ထည့်ပေးပါ။',

            'transactionId.required'         =>
            'Transaction ID ထည့်ပေးပါ။',

            'paymentDate.required'           =>
            'ငွေလွှဲသည့်နေ့ ရွေးပေးပါ။',

            'paymentImage.required'          =>
            'ငွေလွှဲအထောက်အထားပုံ ထည့်ပေးပါ။',
        ]);
    }

    private function getData(Request $request)
    {
        $data = [
            'purchase_id'              => $request->purchaseId,
            'total_amount'             => $request->totalAmount,
            'paid_amount'              => $request->paidAmount,
            'farmer_payment_method_id' => $request->farmerPaymentMethodId,
            'sender_name'              => $request->senderName,
            'sender_account_number'    => $request->senderAccountNumber,
            'payment_date'             => $request->paymentDate,
        ];

        // Payment Image Upload
        if ($request->hasFile('paymentImage')) {

            $fileName = uniqid() . $request->file('paymentImage')->getClientOriginalName();
            $request->file('paymentImage')->move(public_path() . '/FarmerReceiptImg/', $fileName);
            $data['payment_image'] = $fileName;

        }

        // dd($data);

        return $data;
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
