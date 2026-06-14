<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarBodyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'auth'
], function ($router) {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
});

Route::group(['middleware' => ['auth:api']], function () {

    // =========================
    // ROLES
    // =========================
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->middleware('permission:list_role');
        Route::get('/roles_all', [RoleController::class, 'index_all'])->middleware('permission:list_role_all');
        Route::get('/{role}', [RoleController::class, 'show'])->middleware('permission:read_role');
        Route::post('/', [RoleController::class, 'store'])->middleware('permission:create_role');
        Route::put('/{role}', [RoleController::class, 'update'])->middleware('permission:update_role');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->middleware('permission:read_vehicle');
    });

    // =========================
    // PERMISSIONS
    // =========================
    Route::get('permissions', [PermissionController::class, 'index'])->middleware('permission:list_permission');

    // =========================
    // USERS
    // =========================
    Route::prefix('users')->group(function () {
        Route::get('/all', [UserController::class, 'index_all'])->middleware('permission:read_user_all');
    });

    // =========================
    // VEHICLES
    // =========================
    Route::prefix('vehicles')->group(function () {
        Route::get('/existe-placa', [VehicleController::class, 'existePlaca'])->middleware('permission:existe_placa_vehicle');
        Route::get('/', [VehicleController::class, 'index'])->middleware('permission:list_vehicle');
        Route::get('/all', [VehicleController::class, 'index_all'])->middleware('permission:list_vehicle_all');
        Route::post('/', [VehicleController::class, 'store'])->middleware('permission:create_vehicle');
        Route::get('/{vehicle}', [VehicleController::class, 'show'])->middleware('permission:read_vehicle');
        Route::put('/{vehicle}', [VehicleController::class, 'update'])->middleware('permission:update_vehicle');
        Route::delete('/{vehicle}', [VehicleController::class, 'destroy'])->middleware('permission:delete_vehicle');
    });

    // =========================
    // CARBODIES
    // =========================
    Route::prefix('carbodies')->group(function () {
        Route::get('/existe-placa', [CarBodyController::class, 'existePlaca'])->middleware('permission:existe_placa_carbody');
        Route::get('/', [CarBodyController::class, 'index'])->middleware('permission:list_carbody');
        Route::get('/all', [CarBodyController::class, 'index_all'])->middleware('permission:list_carbody_all');
        Route::post('/', [CarBodyController::class, 'store'])->middleware('permission:create_carbody');
        Route::get('/{carBody}', [CarBodyController::class, 'show'])->middleware('permission:read_carbody');
        Route::put('/{carBody}', [CarBodyController::class, 'update'])->middleware('permission:update_carbody');
        Route::delete('/{carBody}', [CarBodyController::class, 'destroy'])->middleware('permission:delete_carbody');
    });

    // =========================
    // DRIVERS
    // =========================
    Route::prefix('drivers')->group(function () {

        Route::get('/', [DriverController::class, 'index'])->middleware('permission:list_driver');
        Route::get('/all', [DriverController::class, 'index_all'])->middleware('permission:list_driver_all');
        Route::post('/', [DriverController::class, 'store'])->middleware('permission:create_driver');
        Route::get('/{driver}', [DriverController::class, 'show'])->middleware('permission:read_driver');
        Route::put('/{driver}', [DriverController::class, 'update'])->middleware('permission:update_driver');
        Route::delete('/{driver}', [DriverController::class, 'destroy'])->middleware('permission:delete_driver');
    });

    // =========================
    // TRIPS
    // =========================
    Route::prefix('trips')->group(function () {

        Route::get('/', [TripController::class, 'index'])->middleware('permission:list_trip');
        Route::get('/all', [TripController::class, 'index_all'])->middleware('permission:list_trip_all');
        Route::post('/', [TripController::class, 'store'])->middleware('permission:create_trip');
        Route::get('/{trip}', [TripController::class, 'show'])->middleware('permission:read_trip');
        Route::put('/{trip}', [TripController::class, 'update'])->middleware('permission:update_trip');
        Route::delete('/{trip}', [TripController::class, 'destroy'])->middleware('permission:delete_trip');
    });

    // =========================
    // DASHBOARD
    // =========================
    Route::prefix('dashboard')->group(function () {
        Route::get('licencias-vencer', [DashboardController::class, 'licencias_vencer'])->middleware('permission:dashboard_licencias_vencer');
        Route::get('info-cards', [DashboardController::class, 'info_cards'])->middleware('permission:dashboard_info_cards');
        Route::get('estado-viajes', [DashboardController::class, 'estado_viajes'])->middleware('permission:dashboard_estado_viajes');
        Route::get('estado-viajes-resumen', [DashboardController::class, 'estado_viajes_resumen'])->middleware('permission:dashboard_estado_viajes_resumen');
    });
});
