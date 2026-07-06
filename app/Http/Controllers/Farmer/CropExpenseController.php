<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Crop_Expense;
use App\Models\Farmer_Crop;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CropExpenseController extends Controller
{
    // create page
    public function create($id)
    {
        $farmerCrop = Farmer_Crop::leftJoin('farmers', 'farmer__crops.farmer_id', 'farmers.id')
            ->leftJoin('crops', 'farmer__crops.crop', 'crops.id')
            ->select('farmer__crops.id', 'farmers.farm_size_acre', 'crops.name')
            ->where('farmer__crops.id', $id)
            ->first();

        // dd($farmerCrop->toArray());
        return view('farmer.cropExpense.create', compact('farmerCrop'));
    }

    public function creation(Request $request)
    {
        $this->checkData($request);

        $data = $this->getData($request);

        if ($request->hasFile('receiptImage')) {
            $fileName = uniqid() . $request->file('receiptImage')->getClientOriginalName();
            $request->file('receiptImage')->move(public_path() . '/CropExpenseReceiptImages/', $fileName);
            $data['receipt_image'] = $fileName;
        }

        // dd($data);

        Crop_Expense::create($data);

        Alert::success('Success Title', 'အချက်အလက်များကို အောင်မြင်စွာ မှတ်တမ်းတင်ပြီးပါပြီ။');

        return to_route('farmer-crop#list');
    }

    private function getData($request)
    {
        return [
            'farmer_crop_id' => $request->farmer_crop_id,
            'expense_type'   => $request->expenseType,
            'amount'         => $request->amount,
            'description'    => $request->description,
            'expense_date'   => $request->date,
        ];
    }

    private function checkData($request)
    {
        $request->validate([
            'farmer_crop_id' => 'required',
            'expenseType'    => 'required',
            'amount'         => 'required|numeric',
            'description'    => 'nullable|string',
            'date'           => 'required|date',
        ]);
    }


}
