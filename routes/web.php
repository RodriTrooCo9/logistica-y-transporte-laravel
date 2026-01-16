<?php

use App\Http\Controllers\ShipmentController;

Route::get('/', function () {
    return view('dashboard');
});

use App\Http\Controllers\ViajeController;

Route::resource('shipments', ShipmentController::class);
Route::resource('viajes', ViajeController::class);
