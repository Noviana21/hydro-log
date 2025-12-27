<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/catatan', 'catatan')->name('catatan');
Route::view('/instalasi', 'instalasi')->name('instalasi');
