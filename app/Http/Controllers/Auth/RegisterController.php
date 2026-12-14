<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PragmaRX\Countries\Package\Countries;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/login';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'country' => ['required', 'string'],
            'gender' => ['required', 'in:Male,Female'],
            'number' => ['required', 'string', 'max:15'],
            'avater_image' => ['required', 'image', 'mimes:jpg,jpeg,png'],
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        return redirect()->route('login')->with('status', 'تم تسجيل حسابك بنجاح، وفي انتظار موافقة موظف الاستقبال.');
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return User
     */


    // ضيف الدالة دي جوه كلاس RegisterController
    public function showRegistrationForm()
    {
        $countries = Countries::all()->pluck('name.common')->sort();
        return view('auth.register', compact('countries'));
    }
    protected function create(array $data)
    {
        $data['avater_image'] = request()->file('avater_image')->store('avatars', 'public');
        $data['password'] = Hash::make($data['password']);

        return User::create($data);
    }
}
