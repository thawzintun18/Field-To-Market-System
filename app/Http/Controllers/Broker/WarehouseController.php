<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Buying_Station;
use App\Models\Warehouse;
use Carbon\Carbon;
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
            $item->capacity = $this->enToMmNumber($item->capacity);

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
    private function CheckData($request)
    {
        $request->validate([
            'name'     => 'required',
            'capacity' => 'required|numeric|min:0',
            'city'     => 'required',
            'location' => 'required',
        ]);
    }

    //GetData
    public function GetData($request, $buying_station_id)
    {
        return [
            'buying_station_id' => $buying_station_id,
            'name'              => $request->name,
            'capacity'          => $request->capacity,
            'city'              => $request->city,
            'location'          => $request->location,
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
            ->get()
            ->map(function ($item) {
                $item->capacity      = $this->enToMmNumber($item->capacity);

                return $item;
            });

        return view('broker.warehouse.detail', compact('warehouse'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }

}
