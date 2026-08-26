<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Quality_Grade;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class QualityGradeController extends Controller
{
    //directPage
    public function directPage()
    {

        $crop = Crop::get();

        return view('broker.qualityGrade.create', compact('crop'));
    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $exists = Quality_Grade::where('crop_id', $request->crop_id)
            ->where('grade_name', $request->grade_name)
            ->exists();

        if ($exists) {

            Alert::error(
                'မအောင်မြင်ပါ',
                'ဒီသီးနှံအတွက် Grade ' . $request->grade_name . ' ကို သတ်မှတ်ပြီးသား ဖြစ်ပါသည်။'
            );

            return back()->withInput();
        }

        $data = $this->GetData($request);

        Quality_Grade::create($data);

        Alert::success('အောင်မြင်ပါသည်', 'အရည်အသွေးအဆင့်ကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return to_route('quality_grade#list');

    }

    //checkGrade
    public function checkGrade(Request $request)
    {
        $grades = Quality_Grade::where('crop_id', $request['crop_id'])
            ->pluck('grade_name')
            ->toArray();

        // dd($grades);

        if (! in_array('A', $grades)) {
            return response()->json([
                'grade' => 'A',
            ]);
        }

        if (! in_array('B', $grades)) {
            return response()->json([
                'grade' => 'B',
            ]);
        }

        if (! in_array('C', $grades)) {
            return response()->json([
                'grade' => 'C',
            ]);
        }

        return response()->json([
            'grade'   => null,
            'message' => 'ဒီသီးနှံအတွက် Grade အားလုံး ထည့်ပြီးပါပြီ။',
        ]);
    }

    //update
    public function update(Request $request, $id)
    {

        $this->UpdateCheckData($request);

        $data = $this->UpdateGetData($request);

        Quality_Grade::where('id', $id)
            ->update($data);

        Alert::success('Success Title', 'သီးနှံအရည်အသွေးအဆင့်အချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('quality_grade#list');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'crop_id'      => 'required',
            'grade_name'   => 'required',
            'max_moisture' => 'required|numeric|min:0',
            'max_impurity' => 'required|numeric|min:0',
        ]);
    }

    //UpdateCheckData
    private function UpdateCheckData($request)
    {
        $request->validate([
            'max_moisture' => 'required',
            'max_impurity' => 'required',
        ]);
    }

    //GetData
    private function GetData($request)
    {
        return [
            'crop_id'      => $request->crop_id,
            'grade_name'   => $request->grade_name,
            'max_moisture' => $request->max_moisture,
            'max_impurity' => $request->max_impurity,
        ];
    }

    //UpdateGetData
    private function UpdateGetData($request)
    {

        return [
            'crop_id'      => $request->crop_id,
            'grade_name'   => $request->grade_name,
            'max_moisture' => $request->max_moisture,
            'max_impurity' => $request->max_impurity,
        ];
    }

    //list
    public function list()
    {

        $qualityGrade = Quality_Grade::leftJoin('crops', 'quality__grades.crop_id', 'crops.id')
            ->select('quality__grades.*', 'crops.name')
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        [
                            'quality__grades.max_moisture',
                            'quality__grades.max_impurity',
                            'quality__grades.grade_name',
                            'crops.name'],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->paginate(5);

        $qualityGrade->getCollection()->transform(function ($item) {
            $item->max_moisture = $this->enToMmNumber(number_format($item->max_moisture, 0));
            $item->max_impurity = $this->enToMmNumber(number_format($item->max_impurity, 0));

            return $item;
        });

        return view('broker.qualityGrade.list', compact('qualityGrade'));
    }

    //delete
    public function delete($id)
    {

        Quality_Grade::where('id', $id)->delete();

        return back();

    }

    //edit
    public function edit($id)
    {

        $qualityGrade = Quality_Grade::leftJoin('crops', 'quality__grades.crop_id', 'crops.id')
            ->select('quality__grades.*', 'crops.name')
            ->where('quality__grades.id', $id)
            ->first();

        return view('broker.qualityGrade.edit', compact('qualityGrade'));

    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
