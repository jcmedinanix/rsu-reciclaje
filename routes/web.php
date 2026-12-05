<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicletypeController;
use App\Http\Controllers\VehiclecolorController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\BrandmodelController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\UsertypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\VacationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MaintenancetimetableController;
use App\Http\Controllers\MaintenancedayController;
use App\Http\Controllers\StaffGroupController;
use App\Http\Controllers\ProgrammingController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('vehicletypes', VehicletypeController::class)->except(['show']);
    Route::resource('colors', VehiclecolorController::class)->except(['show']);
    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('brandmodels', BrandmodelController::class)->except(['show']);
    Route::resource('vehicles', VehicleController::class)->except(['show']);
    Route::get('brands/{brand}/models', [VehicleController::class, 'modelsByBrand'])->name('brands.models');
    Route::get('vehicles/{vehicle}/images', [VehicleController::class, 'images'])->name('vehicles.images');
    Route::post('vehicles/{vehicle}/images', [VehicleController::class, 'storeImages'])->name('vehicles.images.store');
    Route::post('vehicles/{vehicle}/images/{image}/profile', [VehicleController::class, 'setProfile'])->name('vehicles.images.profile');
    Route::delete('vehicles/{vehicle}/images/{image}', [VehicleController::class, 'deleteImage'])->name('vehicles.images.destroy');
    Route::resource('usertypes', UsertypeController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class)->except(['show']);
    Route::resource('contracts', ContractController::class)->except(['show']);
    Route::get('attendances/preview', [AttendanceController::class, 'preview'])->name('attendances.preview');
    Route::resource('attendances', AttendanceController::class)->except(['show']);
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::post('holidays/load-peru', [HolidayController::class, 'loadPeru'])->name('holidays.load');
    Route::resource('holidays', HolidayController::class)->except(['show']);
    Route::get('vacations/balance', [VacationController::class, 'balance'])->name('vacations.balance');
    Route::post('vacations/{vacation}/approve', [VacationController::class, 'approve'])->name('vacations.approve');
    Route::post('vacations/{vacation}/reject', [VacationController::class, 'reject'])->name('vacations.reject');
    Route::resource('vacations', VacationController::class)->except(['show']);
    Route::resource('maintenances', MaintenanceController::class)->except(['show']);
    Route::resource('maintenances.timetables', MaintenancetimetableController::class)->shallow()->except(['show']);

    Route::get('timetables/{timetable}/days', [MaintenancedayController::class, 'index'])->name('timetables.days.index');
    Route::get('maintenance-days/{day}/edit', [MaintenancedayController::class, 'edit'])->name('maintenancedays.edit');
    Route::put('maintenance-days/{day}', [MaintenancedayController::class, 'update'])->name('maintenancedays.update');
    Route::get('staffgroups/availability', [StaffGroupController::class, 'availability'])->name('staffgroups.availability');
    Route::resource('staffgroups', StaffGroupController::class)->except(['show']);
    Route::resource('programmings', ProgrammingController::class)->only(['index']);
});
