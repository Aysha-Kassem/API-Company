<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ServiceController;

// --- Public Routes (User) ---
Route::post('register', [AuthController::class, 'register']); // Optional
Route::post('login', [AuthController::class, 'login']);

Route::apiResource('services', ServiceController::class)->only(['index','show']);
Route::post('orders', [OrderController::class, 'store']);
Route::post('contacts', [ContactController::class, 'store']);

// --- Authenticated Routes ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
});

// --- Admin Routes ---
Route::middleware(['auth:sanctum','is_admin'])->group(function () {
    // إدارة الخدمات
    Route::apiResource('services', ServiceController::class)->except(['index','show']);

    // إدارة الطلبات
    Route::get('orders', [OrderController::class, 'index']); // عرض كل الطلبات مع فلترة
    Route::get('orders/{order}', [OrderController::class, 'show']); // عرض طلب معين
    Route::put('orders/{order}', [OrderController::class, 'update']); // تعديل طلب
    Route::patch('orders/{order}/state', [OrderController::class, 'updateState']); // تغيير حالة الطلب
    Route::delete('orders/{order}', [OrderController::class, 'destroy']); // حذف طلب

    // إدارة الرسائل
    Route::get('contacts', [ContactController::class, 'index']); // عرض كل الرسائل مع بحث
    Route::get('contacts/{contact}', [ContactController::class, 'show']); // عرض رسالة معينة
    Route::put('contacts/{contact}', [ContactController::class, 'update']); // تعديل رسالة
    Route::delete('contacts/{contact}', [ContactController::class, 'destroy']); // حذف رسالة
});



