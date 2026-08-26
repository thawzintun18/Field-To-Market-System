<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Quality_Check;
use App\Models\Quality_Grade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class QualityCheckController extends Controller
{
    //directPage
    public function directPage($id)
    {
        $purchase = Purchase::leftJoin('farmer__crops', 'purchases.farmer_crops_id', 'farmer__crops.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('purchases.*', 'crops.id as crop_id', 'crops.name')
            ->where('purchases.id', $id)
            ->first();

        $quality_grade = Quality_Grade::where('crop_id', $purchase->crop_id)
            ->get()
            ->map(function ($item) {
                $item->max_moisture = $this->enToMmNumber(number_format($item->max_moisture, 0));
                $item->max_impurity = $this->enToMmNumber(number_format($item->max_impurity, 0));
                return $item;
            });

        return view('broker.qualityCheck.create', compact('purchase', 'quality_grade'));
    }

    //create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        Quality_Check::create($data);

        Alert::success('အောင်မြင်ပါသည်', '၀ယ်ယူထားသောသီးနှံအရည်အသွေးစစ်ဆေးမှု အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return to_route('quality_check#list');

    }

    //CheckData
    private function CheckData($request)
    {
        $request->validate([
            'moisture_percentage' => 'required|numeric|min:0',
            'impurity_percentage' => 'required|numeric|min:0',
        ]);
    }

    //GetData
    private function GetData($request)
    {
        $crop_id = Purchase::leftJoin('farmer__crops', 'purchases.farmer_crops_id', '=', 'farmer__crops.id')
            ->where('purchases.id', $request->purchase_id)
            ->value('farmer__crops.crop_id');

        $gradeA = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'A')
            ->first();

        $gradeB = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'B')
            ->first();

        $gradeC = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'C')
            ->first();

        $assignedGradeId = null;

        $moisture = $request->moisture_percentage;
        $impurity = $request->impurity_percentage;

        if (
            $moisture <= $gradeC->max_moisture &&
            $moisture > $gradeB->max_moisture &&
            $impurity <= $gradeC->max_impurity &&
            $impurity > $gradeB->max_impurity
        ) {

            $assignedGradeId = $gradeC->id;

        } elseif (
            $moisture <= $gradeB->max_moisture &&
            $moisture > $gradeA->max_moisture &&
            $impurity <= $gradeB->max_impurity &&
            $impurity > $gradeA->max_impurity
        ) {

            $assignedGradeId = $gradeB->id;

        } else {

            $assignedGradeId = $gradeA->id;

        }

        return [
            'purchase_id'         => $request->purchase_id,
            'moisture_percentage' => $moisture,
            'impurity_percentage' => $impurity,
            'assigned_grade_id'   => $assignedGradeId,
        ];
    }

    //list
    public function list()
    {

        $QualityCheck = Quality_Check::leftJoin(
            'purchases',
            'quality__checks.purchase_id',
            '=',
            'purchases.id'
        )
            ->leftJoin(
                'purchase__requests',
                'purchases.purchase_request_id',
                '=',
                'purchase__requests.id'
            )
            ->leftJoin(
                'buying__stations',
                'purchase__requests.broker_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'farmer__crops',
                'purchases.farmer_crops_id',
                '=',
                'farmer__crops.id'
            )
            ->leftJoin(
                'crops',
                'farmer__crops.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'quality__grades',
                'quality__checks.assigned_grade_id',
                '=',
                'quality__grades.id'
            )
            ->where('buying__stations.owner_user_id', Auth::id())
            ->select(
                'quality__checks.id as quality_check_id',
                'crops.name as crop_name',
                'quality__grades.grade_name',
                'quality__checks.moisture_percentage',
                'quality__checks.impurity_percentage',
                'purchases.net_weight',
                'purchases.purchased_at',
                DB::raw("
            (
                SELECT unit
                FROM harvests
                WHERE harvests.farmer_crop_id = farmer__crops.id
                LIMIT 1
            ) as unit
        ")
            )
            ->when(
                request('searchKey'),
                function ($query) {
                    $query->whereAny(
                        [
                            'quality__grades.grade_name',
                            'quality__checks.moisture_percentage',
                            'quality__checks.impurity_percentage',
                            'purchases.net_weight',
                            'purchases.purchased_at',
                            'crops.name'],
                        'like',
                        '%' . request('searchKey') . '%'
                    );
                }
            )
            ->orderByDesc('quality__checks.id')
            ->paginate(5);

        $QualityCheck->getCollection()->transform(function ($item) {

            $item->net_weight          = $this->enToMmNumber(number_format($item->net_weight, 0));
            $item->moisture_percentage = $this->enToMmNumber(number_format($item->moisture_percentage, 0));
            $item->impurity_percentage = $this->enToMmNumber(number_format($item->impurity_percentage, 0));
            $item->purchased_at        = $this->enToMmNumber(
                Carbon::parse($item->purchased_at)->format('d-m-Y')
            );

            return $item;
        });

        return view('broker.qualityCheck.list', compact('QualityCheck'));

    }

    //delete
    public function delete($id)
    {

        Quality_Check::where('id', $id)->delete();

        return back();

    }

    //edit
    public function edit($id)
    {

        $purchase_id = Quality_Check::where('id', $id)->value('purchase_id');

        $purchase = Purchase::leftJoin('farmer__crops', 'purchases.farmer_crops_id', 'farmer__crops.id')
            ->leftJoin('crops', 'farmer__crops.crop_id', 'crops.id')
            ->select('purchases.*', 'crops.id as crop_id', 'crops.name')
            ->where('purchases.id', $purchase_id)
            ->first();

        $quality_grade = Quality_Grade::where('crop_id', $purchase->crop_id)
            ->get()
            ->map(function ($item) {
                $item->max_moisture = $this->enToMmNumber(number_format($item->max_moisture, 0));
                $item->max_impurity = $this->enToMmNumber(number_format($item->max_impurity, 0));
                return $item;
            });

        $quality_check = Quality_Check::where('id', $id)->first();

        // dd($quality_check->toarray());

        return view('broker.qualityCheck.edit', compact('purchase', 'quality_grade', 'quality_check'));

    }

    //update
    public function update(Request $request, $id)
    {

        $this->UpdateCheckData($request);

        $data = $this->UpdateGetData($request);

        Quality_Check::where('id', $id)->update($data);

        Alert::success('အောင်မြင်ပါသည်', '၀ယ်ယူထားသောသီးနှံအရည်အသွေးစစ်ဆေးမှု အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('quality_check#list');

    }

    //UpdateCheckData
    private function UpdateCheckData($request)
    {
        $request->validate([
            'moisture_percentage' => 'required|numeric|min:0',
            'impurity_percentage' => 'required|numeric|min:0',
        ]);
    }

    //UpdateGetData
    private function UpdateGetData($request)
    {
        $crop_id = Purchase::leftJoin('farmer__crops', 'purchases.farmer_crops_id', '=', 'farmer__crops.id')
            ->where('purchases.id', $request->purchase_id)
            ->value('farmer__crops.crop_id');

        $gradeA = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'A')
            ->first();

        $gradeB = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'B')
            ->first();

        $gradeC = Quality_Grade::where('crop_id', $crop_id)
            ->where('grade_name', 'C')
            ->first();

        $assignedGradeId = null;

        $moisture = $request->moisture_percentage;
        $impurity = $request->impurity_percentage;

        if (
            $moisture <= $gradeC->max_moisture &&
            $moisture > $gradeB->max_moisture &&
            $impurity <= $gradeC->max_impurity &&
            $impurity > $gradeB->max_impurity
        ) {

            $assignedGradeId = $gradeC->id;

        } elseif (
            $moisture <= $gradeB->max_moisture &&
            $moisture > $gradeA->max_moisture &&
            $impurity <= $gradeB->max_impurity &&
            $impurity > $gradeA->max_impurity
        ) {

            $assignedGradeId = $gradeB->id;

        } else {

            $assignedGradeId = $gradeA->id;

        }

        return [
            'moisture_percentage' => $moisture,
            'impurity_percentage' => $impurity,
            'assigned_grade_id'   => $assignedGradeId,
        ];
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
