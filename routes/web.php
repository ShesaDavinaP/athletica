<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TrainerDashboardController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/schedules/active', [ScheduleController::class, 'homeSchedules'])->name('home.schedules.active');

// ADMIN
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // PETUGAS(TRAINER)
    Route::prefix('/trainers')->name('trainers.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
    });

    // MEMBERSHIP
    Route::prefix('/memberships')->name('memberships.')->group(function () {
        Route::get('/', [MembershipController::class, 'index'])->name('index');
        Route::get('/create', [MembershipController::class, 'create'])->name('create');
        Route::post('/store', [MembershipController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MembershipController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MembershipController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [MembershipController::class, 'destroy'])->name('delete');
        Route::get('/trash', [MembershipController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MembershipController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [MembershipController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [MembershipController::class, 'exportExcel'])->name('export');
    });

    // KELAS
    Route::prefix('/classes')->name('classes.')->group(function () {
        Route::get('/', [ClassController::class, 'index'])->name('index');
        Route::get('/create', [ClassController::class, 'create'])->name('create');
        Route::post('/store', [ClassController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ClassController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ClassController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ClassController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ClassController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ClassController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ClassController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [ClassController::class, 'exportExcel'])->name('export');
    });
});

// TRAINER
Route::middleware('isTrainer')->prefix('/trainer')->name('trainer.')->group(function () {

    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');

    // JADWAL
    Route::prefix('/schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::get('/create', [ScheduleController::class, 'create'])->name('create');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export', [ScheduleController::class, 'exportExcel'])->name('export');
    });
});
