<?php

use App\Http\Controllers\Api\ParkingController;
use App\Http\Controllers\Api\SensorController;
use App\Models\RfidLog;
use Illuminate\Support\Facades\Route;

Route::post('/rfid/scan', [ParkingController::class, 'rfidScan']);
Route::post('/slot/status', [ParkingController::class, 'slotStatus']);

Route::get('/rfid/latest', function () {
    return RfidLog::latest()->first();
});

Route::post('/dht/update', [SensorController::class, 'dhtUpdate']);
