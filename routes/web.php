<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontendController;

use App\Http\Controllers\RegisterController;

use App\Http\Controllers\LoginController;


Route::get('/',[FrontendController::class,'index']);

Route::get('index',[FrontendController::class,'index']);

Route::get('register',[RegisterController::class,'register']);

Route::post('register_store',[RegisterController::class,'register_store'])->name('register_store');

Route::get('login',[LoginController::class,'login'])->name('login');

Route::post('login_match',[LoginController::class,'login_match'])->name('login_match');


