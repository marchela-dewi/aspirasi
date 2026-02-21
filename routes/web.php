<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\UserController;

Route::get('/', function () {return redirect('auth/login');
});
Route::get('auth/login', [AuthController::class, 'showLoginForm' ])->name('login');
Route::post('auth/postlogin', [AuthController::class, 'login'])->name('postLogin');

Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('aspirasi', AspirasiController::class);

Route::post('/aspirasi/{aspirasi}/response', 
[ResponseController::class, 'store'])->name('response.store');

Route::middleware(['CekRole:admin'])->group(function () {
    Route::post('/aspirasi/{aspirasi}/update-status',
    [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');  
    });
    Route::get('create/user', [UserController::class, 'create'])->name('create');
    Route::get('index/management', [UserController::class,'indexUser'])->name('index');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{user}/edit', [UserController::class, 'editUser'])->name('user.edit');
    Route::put('/user/{user}', [UserController::class,'update'])->name('user.update');
    Route::delete('user/{users}', [UserController::class, 'destroy'])->name('user.destroy');
});


