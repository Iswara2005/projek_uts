<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\TemanController;
use App\Http\Controllers\pelatihController;
use App\Http\Controllers\PrestasiController;

Route::get('/', function () {
    return view('Home');
});
Route::get('/about', function () {
    return view('about');
});

Route::get('/pemain',[PemainController::class,'index'])->name('listpemain');
Route::get('/pelatih',[PelatihController::class,'index'])->name('listpelatih');
Route::get('/pemain/{id}',[pemainController::class,'detail'])->name('detailteman');
Route::get('/pelatih/{id}',[pelatihController::class,'detail'])->name('detailpelatih');
Route::get('/pertandingan',[PertandinganController::class,'index'])->name('listpertandingan');
Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi');

