<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Buying_Station;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class WarehouseController extends Controller
{
    //directPage
    public function directPage()
    {

        $buying_station_id = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('users.id', Auth::user()->id)
            ->value('buying__stations.id');

        $warehouse = Warehouse::where('buying_station_id', $buying_station_id)
            ->paginate(5);

        $warehouse->getCollection()->transform(function ($item) {
            $item->capacity = $this->enToMmNumber(number_format($item->capacity, 0));

            return $item;
        });

        return view('broker.warehouse.create', compact('warehouse'));
    }

    //create
    public function create(Request $request)
    {

        $buying_station_id = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('users.id', Auth::user()->id)
            ->value('buying__stations.id');

        $this->CheckData($request);

        $data = $this->GetData($request, $buying_station_id);

        Warehouse::create($data);

        Alert::success('အောင်မြင်ပါသည်', 'ဂိုဒေါင်စာရင်းကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return back();

    }

    //update
    public function update(Request $request, $id)
    {

        $buying_station_id = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('users.id', Auth::user()->id)
            ->value('buying__stations.id');

        $this->CheckData($request);

        $data = $this->GetData($request, $buying_station_id);

        Warehouse::where('id', $id)->update($data);

        Alert::success('အောင်မြင်ပါသည်', 'ဂိုဒေါင်ကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('warehouse#directPage');

    }

    //CheckData
    private function CheckData(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'capacity'  => 'required|numeric|min:0',
            'city'      => 'required|string|max:255',
            'location'  => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
    }

    //GetData
    private function GetData(Request $request, $buying_station_id)
    {
        return [
            'buying_station_id' => $buying_station_id,
            'name'              => $request->name,
            'capacity'          => $request->capacity,
            'city'              => $request->city,
            'location'          => $request->location,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
        ];
    }

    //delete
    public function delete($id)
    {

        Warehouse::where('id', $id)->delete();
        return back();

    }

    //edit
    public function edit($id)
    {
        $buying_station_id = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('users.id', Auth::user()->id)
            ->value('buying__stations.id');

        $warehouse = Warehouse::where('buying_station_id', $buying_station_id)
            ->first();

        return view('broker.warehouse.edit', compact('warehouse'));

    }

    //detail
    public function detail($id)
    {

        $buying_station_id = Buying_Station::leftJoin('users', 'buying__stations.owner_user_id', 'users.id')
            ->where('users.id', Auth::user()->id)
            ->value('buying__stations.id');

        $warehouse = Warehouse::where('buying_station_id', $buying_station_id)
            ->where('id', $id)
            ->get()
            ->map(function ($item) {
                $item->capacity = $this->enToMmNumber(number_format($item->capacity, 0));

                return $item;
            });

        $batchList = Batch::leftJoin(
            'warehouses',
            'batches.warehouse_id',
            '=',
            'warehouses.id'
        )
            ->leftJoin(
                'buying__stations',
                'warehouses.buying_station_id',
                '=',
                'buying__stations.id'
            )
            ->leftJoin(
                'crops',
                'batches.crop_id',
                '=',
                'crops.id'
            )
            ->leftJoin(
                'quality__grades',
                'batches.grade_id',
                '=',
                'quality__grades.id'
            )
            ->where('buying__stations.owner_user_id', Auth::id())
            ->where('warehouses.id', $id)
            ->select(
                'batches.id',
                'batches.batch_code',
                'batches.total_quantity',
                'batches.unit',
                'crops.name as crop_name',
                'quality__grades.grade_name'
            )
            ->orderByDesc('batches.id')
            ->paginate(5);

        $batchList->getCollection()->transform(function ($item) {

            $item->total_quantity = $this->enToMmNumber(number_format($item->total_quantity, 0));

            return $item;
        });

        return view('broker.warehouse.detail', compact('warehouse', 'batchList'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
