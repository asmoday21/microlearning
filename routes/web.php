<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::view('/materi', 'materi');
Route::view('/video', 'video');
Route::view('/latihan', 'latihan');
Route::view('/penutup', 'penutup');

Route::prefix('materi')->group(function () {
    
    // Opsi A: Cara Manual (Paling Jelas & Aman)
    // Cocok jika nama file view Anda berbeda-beda atau butuh kontrol spesifik
    Route::view('/1', 'modules.modul_1')->name('modul.1');
    Route::view('/2', 'modules.modul_2')->name('modul.2');
    Route::view('/3', 'modules.modul_3')->name('modul.3');
    Route::view('/4', 'modules.modul_4')->name('modul.4');
    Route::view('/5', 'modules.modul_5')->name('modul.5');

});