<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverSearchController extends Controller
{
    // Driver List
    public function driverList(Request $request)
    {
        $driver = Driver::leftJoin(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->select(
                'drivers.*',
                'users.name',
                'users.phone'
            )
            ->where('drivers.status', 'approved')
            ->where('drivers.is_online', true)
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
            ->orderBy('drivers.id', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('broker.driverSearch.driverSearch',
            compact('driver')
        );
    }


    // Shipment Create Page
    public function create($driver_id)
    {
        $driver = Driver::leftJoin(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->select(
                'drivers.*',
                'users.name',
                'users.phone'
            )
            ->where('drivers.id', $driver_id)
            ->where('drivers.status', 'approved')
            ->firstOrFail();

        return view(
            'broker.shipment.create',
            compact('driver')
        );
    }
}
