<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoompagesController;
use App\Http\Controllers\Admin\BookingpagesController;
use App\Http\Controllers\Admin\CheckpagesController;
use App\Http\Controllers\Admin\PaymentpagesController;
use App\Http\Controllers\Admin\ReportpagesController;
use App\Http\Controllers\Admin\CheckInOutController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AuthController;

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Frontend Routes (สำหรับลูกค้า)
Route::get('/', [RoomController::class, 'index'])->name('home');

Route::prefix('rooms')->group(function () {
    Route::get('/type/{type}', [RoomController::class, 'byType'])->name('rooms.type');
    Route::get('/{room}', [RoomController::class, 'show'])->name('rooms.show');
});

Route::prefix('booking')->group(function () {
    Route::get('/create/{room}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/payment/{booking}', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/payment/{booking}', [BookingController::class, 'uploadPayment'])->name('booking.upload');
    Route::get('/receipt/{booking}', [BookingController::class, 'receipt'])->name('booking.receipt');
});

Route::prefix('calendar')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/check-availability', [CalendarController::class, 'checkAvailability'])->name('calendar.check');
});

// Backend Routes (สำหรับแอดมิน)
Route::prefix('admin')->middleware('auth.admin')->group(function () {
    Route::get('/',[DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Routes หลักที่ต้องการ
    Route::get('/rooms', [RoompagesController::class, 'index'])->name('admin.rooms');
    Route::get('/bookings', [BookingpagesController::class, 'index'])->name('admin.bookings');
    Route::get('/check-in', [CheckInOutController::class, 'checkIn'])->name('admin.checkin');
    Route::get('/payments', [PaymentpagesController::class, 'index'])->name('admin.payments');
    Route::get('/reports', [ReportpagesController::class, 'index'])->name('admin.reports');
    
    // Routes เก่า (สำรองไว้ก่อน)
    Route::get('/roompages',[RoompagesController::class, 'index'])->name('admin.roompages');
    Route::get('/booking',[BookingpagesController::class, 'index'])->name('admin.booking');
    Route::get('/check-in-out',[CheckpagesController::class, 'index'])->name('admin.check-in-out');
    Route::get('/payment',[PaymentpagesController::class, 'index'])->name('admin.payment');
    Route::get('/report',[ReportpagesController::class, 'index'])->name('admin.report');

    Route::post('/upload/{room}', [AdminController::class, 'uploadImage'])->name('admin.upload');

    // Roompages
    Route::get('/create-roompages', [RoompagesController::class, 'create'])->name('admin.create-roompages');
    Route::post('/store-roompages', [RoompagesController::class, 'store'])->name('admin.store-roompages');
    Route::get('/edit-roompages/{id}', [RoompagesController::class, 'edit'])->name('admin.edit-roompages');
    Route::put('/update-roompages/{id}', [RoompagesController::class, 'update'])->name('admin.update-roompages');
    Route::delete('/delete-roompages/{id}',[RoompagesController::class, 'destroy'])->name('admin.delete-roompages');
});