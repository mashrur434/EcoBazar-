<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


    class UserAuthController extends Controller
{
    // SHOW login page
    public function showUserLogin()
    {
        return view('auth.login'); // or auth.login
    }

    // SHOW register page
    public function showUserRegister()
    {
        return view('auth.register'); // or auth.register
    }

    public function register(Request $request)
{
// validation
$request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|min:6',
]);


// create user
$user = User::create([
'name' => $request->name,
'email' => $request->email,
'password' => Hash::make($request->password),
'role' => 'user',
]);


// optional: auto login after register
Auth::login($user);


return redirect('/profile');
}

public function login(Request $request)
{
$request->validate([
'email' => 'required|email',
'password' => 'required',
]);


if (Auth::attempt([
'email' => $request->email,
'password' => $request->password,
'role' => 'user'
])) {
$request->session()->regenerate();
return redirect('/profile');
}


return back()->withErrors([
'email' => 'Invalid credentials',
]);
}


  
  
    

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
