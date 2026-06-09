<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;

Route::prefix('booking')->group(function () {
    Route::get('/cities', [BookingController::class, 'getCities']);
    Route::get('/offices/{cityId}', [BookingController::class, 'getOffices']);
    Route::get('/staff/{cityId}', [BookingController::class, 'getStaff']);
    Route::get('/services', [BookingController::class, 'getServices']);
    Route::post('/calculate-price', [BookingController::class, 'calculatePrice']);
    Route::post('/check-availability', [BookingController::class, 'checkAvailability']);
    // تم نقل مسار التخزين إلى web.php لضمان عمل الجلسات، أو يمكنك إبقاؤه هنا إذا كنت تستخدم Sanctum
});