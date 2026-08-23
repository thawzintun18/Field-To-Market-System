<?php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class FarmerCropController extends Controller
{

    //directPage
    public function directPage()
    {
        return view('farmer.farmer.create');
    }

    // create
    public function create(Request $request)
    {

        $this->CheckData($request);

        $data = $this->GetData($request);

        if ($request->hasFile('image')) {
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . '/FarmerImages/', $fileName);
            $data['image'] = $fileName;
        }

        Farmer::create($data);

        Alert::success('Success Title', 'စိုက်ပျိုးမြေ အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');

        return to_route('farmer#list');

    }

    //update
    public function update(Request $request, $id)
    {

        $this->UpdateCheckData($request);

        $data = $this->UpdateGetData($request);

        if ($request->hasFile('image')) {

            $image_name = Farmer::where('id', $id)->value('image');

            unlink(public_path('FarmerImages/' . $image_name));

            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . '/FarmerImages/', $fileName);
            $data['image'] = $fileName;

        } else {

            $image_name = Farmer::where('id', $id)->value('image');

            $data['image'] = $image_name;
        }

        Farmer::where('id', $id)
            ->update($data);

        Alert::success('Success Title', 'စိုက်ပျိုးမြေအချက်အလက်များကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');

        return to_route('farmer#list');

    }

    // CheckData
    private function CheckData($request)
    {

        $checkData = [
            'acre'     => 'required|numeric|min:0',
            'lat'      => 'required|numeric|min:0',
            'long'     => 'required|numeric|min:0',
            'address'  => 'required',
            'township' => 'required',
            'region'   => 'required',
            // 'image'    => 'required | file | mimes: jpg, jpeg, png, svg',
        ];

        $request->validate($checkData);
    }

    private function UpdateCheckData($request)
    {
        $checkData = [
            'farm_size_acre' => 'required|numeric|min:0',
            'latitude'       => 'required|numeric|min:0',
            'longitude'      => 'required|numeric|min:0',
            'address'        => 'required',
            'township'       => 'required',
            'state_region'   => 'required',

        ];

        $request->validate($checkData);
    }

    // GetData
    private function GetData($request)
    {

        return [
            'user_id'        => Auth::user()->id,
            'address'        => $request->address,
            'township'       => $request->township,
            'state_region'   => $request->region,
            'latitude'       => $request->lat,
            'longitude'      => $request->long,
            'farm_size_acre' => $request->acre,
        ];
    }

    private function UpdateGetData($request)
    {
        return [
            'address'        => $request->address,
            'township'       => $request->township,
            'state_region'   => $request->state_region,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'farm_size_acre' => $request->farm_size_acre,
        ];
    }

    //list
    public function list()
    {
        $farmer = Farmer::where(
            'user_id',
            Auth::user()->id
        )
            ->select(
                'id',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude',
                'image',
                'farm_size_acre'
            )
            ->get()
            ->map(function ($item) {

                $item->farm_size_acreMM =
                $this->enToMmNumber(
                    number_format(
                        (float) $item->farm_size_acre,
                        2
                    )
                );

                $item->latitudeMM  = $this->enToMmNumber($item->latitude);
                $item->longitudeMM = $this->enToMmNumber($item->longitude);

                return $item;
            });

        $crops = Crop::get();

        return view('farmer.farmer.list', compact('farmer', 'crops'));
    }

    // delete
    public function delete($id)
    {

        $image_name = Farmer::where('id', $id)->value('image');

        unlink(public_path('FarmerImages/' . $image_name));

        Farmer::where('id', $id)->delete();

        return back();

    }

    //edit
    public function edit($id)
    {

        $farmer = Farmer::where('id', $id)
            ->where('user_id', Auth::id())
            ->select(
                'id',
                'address',
                'township',
                'state_region',
                'latitude',
                'longitude',
                'image',
                'farm_size_acre'
            )
            ->firstOrFail();

        $farmer->farm_size_acreMM =
        $this->enToMmNumber(
            number_format(
                (float) $farmer->farm_size_acre,
                2
            )
        );

        return view('farmer.farmer.edit', compact('farmer'));

    }

    //detail
    public function detail($id)
    {
        $farmer = Farmer::where('id', $id)->first();

        if (! $farmer) {
            abort(404);
        }
        // dd($farmer->toarray());

        $farmer->farm_size_acre = $this->enToMmNumber($farmer->farm_size_acre);
        $farmer->latitude       = $this->enToMmNumber($farmer->latitude);
        $farmer->longitude      = $this->enToMmNumber($farmer->longitude);

        return view('farmer.farmer.detail', compact('farmer'));
    }

    public function enToMmNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $mm = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $mm, (string) $number);
    }
}
