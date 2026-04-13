<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DosenController;
use App\Http\Controllers\admin\MahasiswaController;
use App\Http\Controllers\HomeController;

//Route::get('/', function () {
   // return view('welcome');
//});

Route::get('/', [HomeController::class, 'ViewData']);

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::resource('/dosens', DosenController::class);
Route::resource('/mahasiswa', MahasiswaController::class);




