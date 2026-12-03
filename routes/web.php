<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/siswa',[siswaController::class,'index']);
Route::get('/siswa/tambah',[siswaController::class,'create']);

