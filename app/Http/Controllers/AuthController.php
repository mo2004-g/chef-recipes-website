<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequest;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function RegisterView(){

       return view('auth.register');
    }

    public function Register(UserRequest $request){

       $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password); 
    $user->role = 'user'; 
    $user->save();

    Auth::login($user);

     return redirect()->route('chef.index');


    }



    public function LoginView(){
        return view('auth.login');
    }
  

public function Login(LoginRequest $request)
{
    $credentials = $request->validated();

    $user = User::where('email', $credentials['email'])->first();

    
    if (! $user) {
        return back()->withErrors([
            'login_error' => '❌ Email or Password is not correct',
        ])->withInput();
    }

    
    if ($user->email !== $credentials['email']) {
        return back()->withErrors([
            'login_error' => '❌ Email or Password is not correct',
        ])->withInput();
    }

    
    if (! Hash::check($credentials['password'], $user->password)) {
        return back()->withErrors([
            'login_error' => '❌ Email or Password is not correct',
        ])->withInput();
    }

    
    Auth::login($user);
    $request->session()->regenerate();

    
    if ($user->role === 'admin') {
        return redirect()->route('Admin.index');
    } else {
        return redirect()->route('chef.index');
    }
}


public function Logout(Request $request)
{
    
    Auth::logout(); 

    $request->session()->invalidate(); 
    $request->session()->regenerateToken(); 

    return redirect('/Chef/login'); 
}


public function loginWithDevice(Request $request)
{
    $request->validate([
        'email'     => 'required|email',
        'password'  => 'required|string',
        'device_id' => 'required|string'
    ]);

    
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'status'  => false,
            'message' => 'Invalid credentials'
        ]);
    }

    
    if (!$user->device_id) {
        $user->update(['device_id' => $request->device_id]);
    }

    
    $token = $user->createToken('mobile_device')->plainTextToken;

    return response()->json([
        'status'  => true,
        'message' => 'Login successful',
        'user'    => $user,
        'token'   => $token
    ], 200);
}


}
