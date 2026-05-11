<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route:: get ('/users',[UserController::class,'index'])->name('users.index');
Route:: get ('/users/{id}',[UserController::class,'edit'])->name('users.edit');
Route:: put ('/users/{id}',[UserController::class,'update'])->name('users.update');
Route:: post ('/users',[UserController::class,'store'])->name('users.store');
Route:: delete ('/users/{id}',[UserController::class,'destroy'])->name('users.destroy');