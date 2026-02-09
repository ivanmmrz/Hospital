<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('auth.login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/health', [MedicalRecordController::class, 'create'])
        ->name('health.create');

    Route::post('/health', [MedicalRecordController::class, 'store'])
        ->name('health.store');

    Route::get('/health/history', [MedicalRecordController::class, 'history'])
        ->name('health.history');

    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::prefix('appointments')->group(function () {

        Route::get('/create', [AppointmentController::class, 'create'])
            ->name('appointments.create');

        Route::post('/', [AppointmentController::class, 'store'])
            ->name('appointments.store');

        Route::patch('/{appointment}/cancel', [AppointmentController::class, 'cancel'])
            ->name('appointments.cancel');

        Route::get('/calendar', fn() => view('appointments.calendar'))
            ->name('appointments.calendar');

        Route::get('/json', [AppointmentController::class, 'json'])
            ->name('appointments.json');

        Route::get('/{appointment}/pdf', [PdfController::class, 'medicalSummary'])
            ->name('appointments.pdf');
    });

    Route::get('/medicamentos', [MedicationController::class, 'index'])
        ->name('medications.index');

    Route::prefix('carrito')->group(function () {

        Route::get('/', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/agregar/{medication}', [CartController::class, 'add'])
            ->name('cart.add');

        Route::post('/actualizar/{medication}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::post('/eliminar/{medication}', [CartController::class, 'remove'])
            ->name('cart.remove');

        Route::post('/vaciar', [CartController::class, 'clear'])
            ->name('cart.clear');

        Route::post('/factura', [CartController::class, 'invoice'])
            ->name('cart.invoice');
    });

    Route::middleware('role:admin')
        ->prefix('admin')
        ->group(function () {

            Route::get('/doctors', [AdminDoctorController::class, 'index'])
                ->name('admin.doctors.index');

            Route::post('/doctors', [AdminDoctorController::class, 'store'])
                ->name('admin.doctors.store');
        });
});

require __DIR__ . '/auth.php';