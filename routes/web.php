<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login',
[AuthController::class,'showLogin'])
->name('login');

Route::post('/login',
[AuthController::class,'login']);

Route::get('/register',
[AuthController::class,'showRegister'])
->name('register');

Route::post('/register',
[AuthController::class,'register']);

Route::middleware('auth')->group(function(){

Route::get(
'/admin/dashboard',
[AdminController::class,'dashboard']
);

Route::get(
'/admin/users',
[AdminController::class,'users']
);

Route::get(
'/admin/journals',
[AdminController::class,'journals']
);

});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function(){

    // Dashboard (Journal dashboard)
    Route::get('/dashboard',
    [JournalController::class,'index'])
    ->name('dashboard');


    Route::post(
    '/journal/store',
    [JournalController::class,'store']
);

Route::put(
    '/journal/{id}',
    [JournalController::class,'update']
);

Route::delete(
    '/journal/{id}',
    [JournalController::class,'destroy']
);

Route::get(
    '/journal/search',
    [JournalController::class,'search']
);


    Route::get('/logout',
    [AuthController::class,'logout'])
    ->name('logout');

    Route::get(
'/profile',
[ProfileController::class,'index']
);

Route::post(
'/profile/update',
[ProfileController::class,'update']
);

Route::get(
'/admin/dashboard',
[AdminController::class,'dashboard']
);

Route::middleware(['auth'])
->group(function(){

Route::get(
'/admin/users',
[AdminController::class,'users']
);

Route::post(
'/admin/users',
[AdminController::class,'storeUser']
);

Route::put(
'/admin/users/{id}',
[AdminController::class,'updateUser']
);

Route::delete(
'/admin/users/{id}',
[AdminController::class,'deleteUser']
);

});

Route::delete(
'/admin/journals/{id}',
[AdminController::class,'deleteJournal']
);

});
