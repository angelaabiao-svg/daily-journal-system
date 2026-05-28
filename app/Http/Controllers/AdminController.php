<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Journal;

class AdminController extends Controller
{

public function dashboard()
{

$totalUsers=
User::count();

$activeUsers=
User::where(
'status',
'active'
)->count();

$inactiveUsers=
User::where(
'status',
'inactive'
)->count();


$users=
User::withCount(
'journals'
)->get();


return view(
'admin.dashboard',
compact(
'totalUsers',
'activeUsers',
'inactiveUsers',
'users'
)

);

}

public function users()
{

$users=User::all();

return view(
'admin.users',
compact('users')
);

}

public function journals()
{

$journals=
Journal::with(
'user'
)
->latest()
->get();

return view(
'admin.journals',
compact('journals')
);

}

public function deleteJournal($id)
{

Journal::findOrFail($id)
->delete();

return back()
->with(
'success',
'Journal deleted successfully'
);

}

public function updateUser(
Request $request,
$id
){

$user=User::findOrFail($id);

$user->name=
$request->name;

$user->email=
$request->email;

$user->status=
$request->status;

$user->role=
$request->role;

$user->save();

return back()
->with(
'success',
'User updated successfully'
);

}

public function storeUser(Request $request)
{

User::create([

'name'=>$request->name,
'email'=>$request->email,
'password'=>$request->password,
'role'=>$request->role,
'status'=>$request->status

]);

return back()
->with(
'success',
'User added successfully'
);

}




public function deleteUser($id)
{

User::findOrFail($id)
->delete();

return back()
->with(
'success',
'User deleted successfully'
);

}



}