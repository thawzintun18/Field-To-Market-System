<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\User_Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('authentication.home.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'              => ['required', 'confirmed'],
            'password_confirmation' => ['required', 'same:password'],

            // 'password'     => ['required',
            //     Password::min(6)
            //         ->max(8)
            //         ->mixedCase()
            //         ->letters()
            //         ->symbols()
            //         ->numbers()],
            // 'password_confirmation' => ['required',
            //     Password::min(6)
            //         ->max(8)
            //         ->mixedCase()
            //         ->letters()
            //         ->symbols()
            //         ->numbers()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $role_id = Role::where('name', 'Farmer')->value('id');

        // dd($role_id);

        User_Role::create([
            'user_id' => $user->id,
            'role_id' => $role_id,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('switch.farmer', absolute: false));
    }
}
