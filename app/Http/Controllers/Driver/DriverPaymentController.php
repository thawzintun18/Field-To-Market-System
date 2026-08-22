<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DriverPaymentController extends Controller
{
    // list
    public function list()
    {
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->first();

        $paymentMethods = DB::table('driver_payment_methods')
            ->leftJoin(
                'drivers',
                'driver_payment_methods.driver_id',
                '=',
                'drivers.id'
            )
            ->leftJoin(
                'users',
                'drivers.user_id',
                '=',
                'users.id'
            )
            ->where('driver_payment_methods.driver_id', $driver->id)
            ->select(
                'driver_payment_methods.*'
            )
            ->orderByDesc('driver_payment_methods.created_at')
            ->get();

        // dd($paymentMethods->toArray());

        return view(
            'driver.payment_method.list',
            compact('paymentMethods')
        );
    }

// create
    public function create()
    {
        return view('driver.payment_method.create');
    }

// store
    public function store(Request $request)
    {
        $request->validate([
            'method_type'    => 'required|string|max:100',
            'account_name'   => 'required|string|max:255',
            'account_number' => 'required|string|max:100',
        ], [
            'method_type.required'    => 'Payment Method ရွေးချယ်ပါ။',
            'account_name.required'   => 'Account Name ထည့်ပါ။',
            'account_number.required' => 'Account Number ထည့်ပါ။',
        ]);

        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->first();

        DB::table('driver_payment_methods')->insert([
            'driver_id'        => $driver->id,
            'method_type'    => $request->method_type,
            'account_name'   => $request->account_name,
            'account_number' => $request->account_number,
            'status'         => 'pending',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()
            ->route('driver#paymentMethodList')
            ->with(
                'success',
                'Payment Method ထည့်သွင်းပြီးပါပြီ။ Admin အတည်ပြုရန် စောင့်ဆိုင်းပေးပါ။'
            );
    }

// edit
    public function edit($id)
    {
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->first();
        
        $paymentMethod = DB::table('driver_payment_methods')
            ->where('id', $id)
            ->where('driver_id', $driver->id)
            ->first();

        if (! $paymentMethod) {
            abort(404);
        }

        return view(
            'driver.payment_method.edit',
            compact('paymentMethod')
        );
    }

// update
    public function update(Request $request)
    {
        $request->validate([
            'id'             => 'required|integer',

            'method_type'    => 'required|string|max:100',

            'account_name'   => 'required|string|max:255',

            'account_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('driver_payment_methods', 'account_number')
                    ->ignore($request->id),
            ],
        ]);
        
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->first();

        $paymentMethod = DB::table('driver_payment_methods')
            ->where('id', $request->id)
            ->where('driver_id', $driver->id)
            ->first();

        if (! $paymentMethod) {
            abort(404);
        }


        DB::table('driver_payment_methods')
            ->where('id', $request->id)
            ->where('driver_id', $driver->id)
            ->update([
                'method_type'    => $request->method_type,
                'account_name'   => $request->account_name,
                'account_number' => $request->account_number,

                // Edited account needs re-approval
                'status'         => 'pending',

                'updated_at'     => now(),
            ]);

        return redirect()
            ->route('driver#paymentMethodList')
            ->with(
                'success',
                'Payment Method ပြင်ဆင်ပြီးပါပြီ။ Admin အတည်ပြုရန် စောင့်ဆိုင်းပေးပါ။'
            );
    }
// delete
    public function delete($id)
    {
        $userId = Auth::id();

        $driver = DB::table('drivers')
            ->where('user_id', $userId)
            ->first();

        $paymentMethod = DB::table('driver_payment_methods')
            ->where('id', $id)
            ->where('driver_id', $driver->id)
            ->first();

        if (! $paymentMethod) {
            abort(404);
        }

        DB::table('driver_payment_methods')
            ->where('id', $id)
            ->where('driver_id', $driver->id)
            ->delete();

        return redirect()
            ->route('driver#paymentMethodList')
            ->with(
                'success',
                'Payment Method ဖျက်ပြီးပါပြီ။'
            );
    }
}
