<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\FarmerPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentMethodController extends Controller
{
    // list page
    public function list(){
        $payments = FarmerPaymentMethod::where('user_id', Auth::user()->id )->get();
        return view('farmer.paymentMethod.list', compact('payments'));
    }

    // direct create page
    public function directPage(){
        return view('farmer.paymentMethod.create');
    }

    // edit page
    public function edit($id){
        $payments = FarmerPaymentMethod::where('id', $id)->first();
        return view('farmer.paymentMethod.edit', compact('payments'));
    }

    public function delete($id){
        FarmerPaymentMethod::where('id', $id)->delete();

        return back();
    }

    public function create(Request $request){
        $this->checkData($request);

        $data = $this->getData($request);
        // dd($data);
        FarmerPaymentMethod::create($data);

        Alert::success('Success Title', 'အကောင့်သစ်အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return to_route('farmer#paymentList');
    }

    public function update(Request $request, $id){
        $this->checkData($request, $id);

        $data = $this->getDataUpdate($request);
        // dd($data);
        FarmerPaymentMethod::where('id', $request->id)->update($data);
        Alert::success('Success Title', 'အကောင့်အချက်အလက်အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('farmer#paymentList');
    }

    private function checkData($request, $id = null){
        $request->validate([
            'accType' => 'required|max:15',
            'accName' => 'required',
            'accNumber' => [
            'required',
            'numeric',
            Rule::unique('farmer_payment_methods', 'account_number')->ignore($id),
        ],
        ]);
    }

    private function getData($request){
        return [
            'user_id' => Auth::user()->id,
            'method_type' => $request->accType,
            'account_name' => $request->accName,
            'account_number' => $request->accNumber,
            'status' => 'pending'
        ];
    }

    private function getDataUpdate($request){
        return [
            'user_id' => Auth::user()->id,
            'method_type' => $request->accType,
            'account_name' => $request->accName,
            'account_number' => $request->accNumber,
            'status' => 'pending'
        ];
    }
}
