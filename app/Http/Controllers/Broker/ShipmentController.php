<?php
namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BuyerOrder;
use App\Models\Driver;
use Illuminate\Http\Request;

// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
class ShipmentController extends Controller
{
    public function driverList(Request $request, $buyerOrderId)
    {
        // Buyer Order
        $buyerOrder = BuyerOrder::leftJoin(
            'crops',
            'buyer_orders.crop_id',
            '=',
            'crops.id'
        )
            ->select(
                'buyer_orders.*',
                'crops.name as crop_name'
            )
            ->where('buyer_orders.id', $buyerOrderId)
            ->firstOrFail();

        // Driver List
        $driver = Driver::leftJoin(
            'users',
            'drivers.user_id',
            '=',
            'users.id'
        )
            ->select(
                'drivers.id',
                'drivers.user_id',
                'drivers.gender',
                'drivers.license_number',
                'drivers.experience_year',
                'drivers.vehicle_type',
                'drivers.vehicle_brand',
                'drivers.vehicle_model',
                'drivers.vehicle_number',
                'drivers.vehicle_image',
                'drivers.load_capacity',
                'drivers.status',
                'users.name',
                'drivers.phone'
            )
            ->where('drivers.status', 'approved')

            ->when($request->search, function ($query) use ($request) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where('users.name', 'like', "%{$search}%")
                        ->orWhere('users.phone', 'like', "%{$search}%")
                        ->orWhere(
                            'drivers.vehicle_number',
                            'like',
                            "%{$search}%"
                        );

                });

            })

            ->paginate(10)
            ->withQueryString();

        // dd($driver->toArray());

        return view(
            'broker.shipment.driverList',
            compact(
                'buyerOrder',
                'driver'
            )
        );
    }
    public function create($buyerOrderId, $driver_id)
    {
        $driver = Driver::leftJoin(
            'users',
            'drivers.user_id',
            '=',
            'users.id'
        )
            ->where('drivers.id', $driver_id)
            ->select(
                'drivers.*',
                'users.name',
                'users.phone'
            )
            ->firstOrFail();

        $buyerOrder = BuyerOrder::leftJoin(
            'crops',
            'buyer_orders.crop_id',
            '=',
            'crops.id'
        )
            ->where('buyer_orders.id', $buyerOrderId)
            ->select(
                'buyer_orders.*',
                'crops.name as crop_name'
            )
            ->firstOrFail();

        $batch = Batch::leftJoin(
            'crops',
            'batches.crop_id',
            '=',
            'crops.id'
        )
        ->leftJoin(
            'warehouses',
            'batches.warehouse_id',
            '=',
            'warehouses.id'
        )
        ->where(
            'batches.total_quantity',
            '>',
            0
        )
        ->select(
            'batches.id',
            'batches.batch_code',
            'batches.total_quantity',
            'batches.unit',
            'batches.warehouse_id',
            'crops.name as crop_name',
            'warehouses.name as warehouse_name'
        )
        ->orderBy('batches.id')
        ->get();

        return view(
            'broker.shipment.create',
            compact(
                'driver',
                'buyerOrder',
                'batch'
            )
        );
    }
}
