<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected function redirectTo()
    {
        $role = Auth::user()->role;

        return match ($role) {
            'admin'        => '/admin/mangers',
            'manager'      => '/manager/dashboard',
            'reception' => '/reception/dashboard',
            'user'       => '/client/reservations',
        };
    }
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    protected function loggedOut(Request $request)
    {
        return redirect()->route('login'); // أو redirect('/login')
    }
    protected function authenticated(Request $request, $user)
    {
        if ($user->is_banned) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been banned.',
            ]);
        }

        if ($user->role === 'user' && !$user->is_approved) {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => 'حسابك لسه في انتظار موافقة موظف الاستقبال.',
            ]);
        }
        $user->update([
            'last_login_at' => now(),
        ]);
    }
}
