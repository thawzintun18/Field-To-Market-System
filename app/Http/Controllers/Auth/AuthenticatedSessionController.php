<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User_Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('authentication.home.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

        $roles = User_Role::leftJoin('roles', 'user__roles.role_id', 'roles.id')
            ->where('user__roles.user_id', $request->user()->id)
            ->pluck('roles.name');

        // dd($roles->count());

        // if ($roles->count() == 1 && $roles->contains('Farmer')) {

        //     return redirect()->intended(route('switch.farmer', absolute: false));

        // } elseif ($roles->count() == 1 && $roles->contains('ProcurementStaff')) {

        //     return redirect()->intended(route('switch.broker', absolute: false));

        // }elseif ($roles->count() == 1 && $roles->contains('Buyer')) {

        //     return redirect()->intended(route('switch.buyer', absolute: false));

        // }elseif ($roles->count() == 1 && $roles->contains('Admin')) {

        //     return redirect()->intended(route('switch.admin', absolute: false));

        // }
        // else {

        //     return redirect()->intended(route('authentication#driectPage', absolute: false));

        // }

        if ($roles->count() == 1 && $roles->contains('Farmer')) {

            return redirect()->route('switch.farmer');

        } elseif ($roles->count() == 1 && $roles->contains('ProcurementStaff')) {

            return redirect()->route('switch.broker');

        } elseif ($roles->count() == 1 && $roles->contains('Buyer')) {

            return redirect()->route('switch.buyer');

        } elseif ($roles->count() == 1 && $roles->contains('Admin')) {

            return redirect()->route('switch.admin');

        }

        return redirect()->route('authentication#driectPage');

    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
