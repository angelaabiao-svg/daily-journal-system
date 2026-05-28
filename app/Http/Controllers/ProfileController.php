<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{

public function index()
{

return view(
'user.profile'
);

}


public function update(
Request $request
){

$user=Auth::user();

$request->validate([

'name'=>'required',
'email'=>'required'

]);

if(
$request->hasFile(
'profile_image'
)
){

$image=
time().
'.'.
$request
->profile_image
->extension();

$request
->profile_image
->move(
public_path(
'uploads'
),
$image
);

$user->profile_image=
$image;

}

$user->name=
$request->name;

$user->email=
$request->email;

$user->save();

return back()
->with(
'success',
'Profile updated successfully'
);

}

}