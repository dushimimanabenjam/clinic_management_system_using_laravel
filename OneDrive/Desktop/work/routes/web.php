<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Email verification
    Route::get('/email/verify', [VerificationController::class, 'showVerifyForm'])->name('verification.notice');
    Route::post('/email/verify', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

    Route::get('/', [PatientController::class, 'index'])->name('home');

    // Patient routes
    Route::get('/patient', [PatientController::class, 'create'])->name('patient.create');
    Route::post('/patient', [PatientController::class, 'store'])->name('patient.store');
    Route::get('/patient/index', [PatientController::class, 'index'])->name('patient.index');
    Route::get('/patient/{patient}', [PatientController::class, 'show'])->name('patient.show');
    Route::put('/patient/{patient}', [PatientController::class, 'update'])->name('patient.update');
    Route::get('/patient/{patient}/edit', [PatientController::class, 'edit'])->name('patient.edit');
    Route::delete('/patient/{patient}', [PatientController::class, 'destroy'])->name('patient.destroy');
    Route::get('/patient/{patient}/delete', [PatientController::class, 'confirmDelete'])->name('patient.confirm-delete');

    // Doctor routes
    Route::get('/doctor', [DoctorController::class, 'create'])->name('doctor.create');
    Route::post('/doctor', [DoctorController::class, 'store'])->name('doctor.store');
    Route::get('/doctor/index', [DoctorController::class, 'index'])->name('doctor.index');
    Route::get('/doctor/{doctor}', [DoctorController::class, 'show'])->name('doctor.show');
    Route::put('/doctor/{doctor}', [DoctorController::class, 'update'])->name('doctor.update');
    Route::get('/doctor/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctor.edit');
    Route::delete('/doctor/{doctor}', [DoctorController::class, 'destroy'])->name('doctor.destroy');
    Route::get('/doctor/{doctor}/delete', [DoctorController::class, 'confirmDelete'])->name('doctor.confirm-delete');

    // Appointment routes
    Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointment.create');
    Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::get('/appointment/index', [AppointmentController::class, 'index'])->name('appointment.index');
    Route::get('/appointment/{appointment}', [AppointmentController::class, 'show'])->name('appointment.show');
    Route::put('/appointment/{appointment}', [AppointmentController::class, 'update'])->name('appointment.update');
    Route::get('/appointment/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointment.edit');
    Route::delete('/appointment/{appointment}', [AppointmentController::class, 'destroy'])->name('appointment.destroy');
    Route::get('/appointment/{appointment}/delete', [AppointmentController::class, 'confirmDelete'])->name('appointment.confirm-delete');
});
