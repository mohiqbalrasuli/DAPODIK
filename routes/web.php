<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MadrasahController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\PengajarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard',[DashboardController::class,'index']);

// madrasah
Route::get('/madrasah', [MadrasahController::class, 'index']);
Route::get('/madrasah/create', [MadrasahController::class, 'create']);
Route::post('/madrasah/store', [MadrasahController::class, 'store']);
Route::get('/madrasah/edit/{id}', [MadrasahController::class, 'edit']);
Route::post('/madrasah/update/{id}', [MadrasahController::class, 'update']);
Route::get('/madrasah/delete/{id}', [MadrasahController::class, 'destroy']);

// pengajar
Route::get('/pengajar', [PengajarController::class, 'index']);
Route::get('/pengajar/create', [PengajarController::class, 'create']);
Route::post('/pengajar/store', [PengajarController::class, 'store']);
Route::get('/pengajar/edit/{id}', [PengajarController::class, 'edit']);
Route::post('/pengajar/update/{id}', [PengajarController::class, 'update']);
Route::get('/pengajar/delete/{id}', [PengajarController::class, 'destroy']);

// murid
Route::get('/murid',[MuridController::class,'index']);
Route::get('/murid/create',[MuridController::class,'create']);
Route::post('/murid/store',[MuridController::class,'store']);
Route::get('/murid/edit/{id}',[MuridController::class,'edit']);
Route::post('/murid/update/{id}',[MuridController::class,'update']);
Route::get('/murid/delete/{id}',[MuridController::class,'destroy']);