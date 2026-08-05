<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\FarmerPaymentMethod;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PurchasePaymentController extends Controller
{
    public function showPage($id)
    {
        $purchase = Purchase::findOrFail($id);

        $paidAmount = PurchasePayment::where('purchase_id', $id)->sum('paid_amount');

        $remainingAmount = $purchase->total_amount - $paidAmount;

        $paymentHistory = PurchasePayment::leftJoin(
            'farmer_payment_methods',
            'purchase_payments.payment_method_id',
            '=',
            'farmer_payment_methods.id'
        )
        ->select(
            'purchase_payments.*',
            'farmer_payment_methods.method_type',
            'farmer_payment_methods.account_name',
            'farmer_payment_methods.account_number'
        )
        ->where('purchase_id', $id)
        ->latest()
        ->get();

        return view('broker.purchase_payment.showPurchasePaymentList', compact(
            'purchase',
            'paidAmount',
            'remainingAmount',
            'paymentHistory'
        ));
    }

    public function directPage($id)
    {
        $purchase = Purchase::findOrFail($id);
        $farmerPaymentMethod = FarmerPaymentMethod::get();
        $paidAmount = PurchasePayment::where('purchase_id', $id)->sum('paid_amount');

        // dd($purchase->toArray());
        return view('broker.purchase_payment.create', compact('purchase', 'farmerPaymentMethod', 'paidAmount'));
    }

    public function create(Request $request)
    {
        $this->checkData($request);
        $data = $this->getData($request);
        if (($data['total_amount']) - ($data['paid_amount']) != 0) {
            $data['status'] = 'partial';
        } else {
            $data['status'] = 'complete';
        }
        // dd($data);
        PurchasePayment::create($data);
        Alert::success('အောင်မြင်ပါသည်', 'ဝယ်ယူမှုကို အောင်မြင်စွာ ငွေပေးချေပြီးပါပြီ။');

        return to_route('purchase#list');
    }

    private function checkData($request)
    {
        $request->validate([
            'totalAmount'         => 'required|numeric',
            'paidAmount'          => 'required|numeric|lte:totalAmount',
            'farmerPaymentMethod' => 'required|numeric',
        ]);
    }

    private function getData($request)
    {
        return [
            'total_amount'      => $request->totalAmount,
            'paid_amount'       => $request->paidAmount,
            'payment_method_id' => $request->farmerPaymentMethod,
            'purchase_id'       => $request->purchaseId
        ];
    }
}
