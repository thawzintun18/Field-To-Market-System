<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\BrokerPaymentMethod as ModelsBrokerPaymentMethod;
use App\Models\Buying_Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BrokerPaymentMethod extends Controller
{
    //directPage
    public function directPage()
    {

        $brokerPayment = ModelsBrokerPaymentMethod::leftJoin('buying__stations', 'broker_payment_methods.broker_id', 'buying__stations.id')
            ->where('buying__stations.owner_user_id', Auth::user()->id)
            ->select('broker_payment_methods.id', 'broker_payment_methods.method_type', 'broker_payment_methods.account_name', 'broker_payment_methods.account_number', 'broker_payment_methods.status')
            ->paginate(5);

        $brokerPayment->getCollection()->transform(function ($item) {
            $item->account_number = $this->enToMmNumber($item->account_number);
            return $item;
        });

        // dd($brokerPayment->toarray());

        return view('broker.brokerPaymentMethod.create', compact('brokerPayment'));

    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $paymentData = $this->GetData($request);

        ModelsBrokerPaymentMethod::create($paymentData);

        Alert::success('အောင်မြင်ပါသည်', 'ငွေလက်ခံအကောင့်ကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return back();
    }

    //update
    public function update(Request $request , $id){

        $this->CheckData($request);

        $paymentData = $this->UpdateGetData($request);

        ModelsBrokerPaymentMethod::where('id' , $id)->update($paymentData);

        Alert::success('Success Title', 'ငွေလက်ခံအကောင့်ကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('brokerPaymentMethod#directPage');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'method_type'    => 'required',
            'account_name'   => 'required',
            'account_number' => 'required',
        ]);
    }

    //UpdateGetData
    private function UpdateGetData($request){
        return [
            'method_type'    => $request->method_type,
            'account_name'   => $request->account_name,
            'account_number' => $request->account_number,
            'status'         => 'pending',
        ];
    }

    //GetData
    private function GetData($request)
    {
        $broker_id = Buying_Station::where('owner_user_id', Auth::user()->id)
            ->value('id');

        return [
            'broker_id'      => $broker_id,
            'method_type'    => $request->method_type,
            'account_name'   => $request->account_name,
            'account_number' => $request->account_number,
            'status'         => 'pending',
        ];
    }

    //delete
    public function delete($id)
    {

        ModelsBrokerPaymentMethod::where('id', $id)->delete();

        return back();

    }

    //edit
    public function edit($id)
    {

        $brokerPayment = ModelsBrokerPaymentMethod::leftJoin('buying__stations', 'broker_payment_methods.broker_id', 'buying__stations.id')
            ->where('buying__stations.owner_user_id', Auth::user()->id)
            ->where('broker_payment_methods.id' , $id)
            ->select('broker_payment_methods.id', 'broker_payment_methods.method_type', 'broker_payment_methods.account_name', 'broker_payment_methods.account_number', 'broker_payment_methods.status')
            ->first();

        // dd($brokerPayment->toarray());

        return view('broker.brokerPaymentMethod.edit', compact('brokerPayment'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
