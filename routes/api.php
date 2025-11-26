<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/devices/register', [DeviceController::class, 'register']);
});

// Public for pings (but signed – no auth, HMAC instead)
Route::post('/devices/{id}/ping', [DeviceController::class, 'ping']);