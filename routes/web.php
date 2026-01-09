<?php

use App\Http\Controllers\DateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/cek-hari');
});

Route::get('/cek-hari', [DateController::class, 'index']);
Route::post('/cek-hari', [DateController::class, 'cekHari']);
