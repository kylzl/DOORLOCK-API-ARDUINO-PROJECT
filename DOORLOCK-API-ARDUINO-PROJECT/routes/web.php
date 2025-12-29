<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\QrController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/rooms', [RoomsController::class, 'index'])->name('rooms.index');
Route::post('/rooms/{room}/update-status', [RoomsController::class, 'updateStatus'])->name('rooms.updateStatus');
Route::get('/qr/{qr}', [QrController::class, 'show'])->name('qr.view');