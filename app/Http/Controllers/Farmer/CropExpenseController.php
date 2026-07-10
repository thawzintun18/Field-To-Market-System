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
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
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

    public function edit($id)
    {
        $cropExpense = Farmer_Crop::leftJoin('crop_expenses', 'farmer__crops.id', '=', 'crop_expenses.farmer_crop_id')
            ->leftJoin('farmers', 'farmer__crops.farmer_id', '=', 'farmers.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', '=', 'crops.id')
            ->select(
                'farmer__crops.id as farmer_crop_id',
                'crops.name',
                'farmers.farm_size_acre',
                'crop_expenses.id',
                'crop_expenses.expense_date',
                'crop_expenses.expense_type',
                'crop_expenses.description',
                'crop_expenses.amount',
                'crop_expenses.receipt_image'
            )
            ->where('crop_expenses.id', $id)
            ->first();

        // dd($cropExpense->toArray());

        return view('farmer.cropExpense.edit', compact('cropExpense'));
    }

    public function update(Request $request)
    {
        $this->checkData($request);

        $data = $this->getData($request);

        if ($request->hasFile('receiptImage')) {

            $image_name = Crop_Expense::where('id', $request->cropExpenseId)->value('receipt_image');

            unlink(public_path('CropExpenseReceiptImages/' . $image_name));

            $fileName = uniqid() . $request->file('receiptImage')->getClientOriginalName();
            $request->file('receiptImage')->move(public_path() . '/CropExpenseReceiptImages/', $fileName);
            $data['receipt_image'] = $fileName;

        }else{
           $image_name = Crop_Expense::where('id', $request->cropExpenseId)->value('receipt_image');

            $data['receipt_image'] = $image_name;
        }

        // dd($data['id']);
        Crop_Expense::where('id', $request->cropExpenseId)->update($data);

        Alert::success('Success Title', 'အချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('farmer-crop#list');
    }

    public function delete($id)
    {
        $cropExpense = Crop_Expense::find($id);

        if (! $cropExpense) {
            return back()->with('error', 'အချက်အလက်မရှိပါ။');
        }

        // Delete receipt image
        if ($cropExpense->receipt_image) {
            $imagePath = public_path('CropExpenseReceiptImages/' . $cropExpense->receipt_image);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete database record
        $cropExpense->delete();

        return back()->with('success', 'Crop expense deleted successfully.');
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
