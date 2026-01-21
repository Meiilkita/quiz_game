<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request; // <-- TAMBAHKAN INI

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
    protected $redirectTo = '/home';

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
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        \Log::info('=== REGISTER ATTEMPT ===');
        \Log::info('Data:', $data);
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        
        \Log::info('User created:', ['id' => $user->id, 'email' => $user->email]);
        
        // Force login user
        \Auth::login($user);
        \Log::info('User logged in manually');
        \Log::info('Auth check: ' . (\Auth::check() ? 'YES' : 'NO'));
        \Log::info('Auth user: ' . (\Auth::user() ? \Auth::user()->email : 'NULL'));
        
        return $user;
    }
    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        \Log::info('User registered successfully: ' . $user->email);
        
        // Tambahkan pesan sukses
        session()->flash('success', 'Registration successful! Welcome ' . $user->name);
        
        // Jika ingin redirect ke halaman tertentu
        // return redirect()->route('dashboard');
    }

    /**
     * Override redirect path after registration
     */
    public function redirectTo()
    {
        return route('home');
    }
}