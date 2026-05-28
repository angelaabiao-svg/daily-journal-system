<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

public function showLogin()
{
return view('login');
}

public function showRegister()
{
return view('register');
}

public function register(Request $request)
{

$request->validate([

'name'=>'required',
'email'=>'required|email|unique:users',
'password'=>'required|min:5|confirmed'

]);

$user=User::create([

'name'=>$request->name,

'email'=>$request->email,

'password'=>$request->password,

'role'=>'user'

]);

if(!$user){

dd("User not saved");

}

return redirect()
->route('login')
->with(
'success',
'Account created successfully'
);

}

public function login(Request $request)
{

$credentials=[

'email'=>$request->email,
'password'=>$request->password

];

if(Auth::attempt($credentials))
{

$request->session()->regenerate();

if(Auth::user()->role=='admin'){

return redirect('/admin/dashboard');

}

return redirect('/dashboard');

}

return back()
->with('error',
'Invalid login credentials');

}

public function dashboard()
{
return view('user.dashboard');
}

public function logout()
{

Auth::logout();

return redirect('/login')
->with(
'success',
'Account registered successfully'
);

}

}