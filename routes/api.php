<?php

use App\Http\Controllers\CartridgeInstallationsController;
use App\Http\Controllers\CartridgesController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::prefix('printers')->group(function () {
    Route::get('/', [PrinterController::class, 'index']);
    Route::post('/', [PrinterController::class, 'store']);
    Route::get('/{id}', [PrinterController::class, 'show']);
    Route::put('/{id}', [PrinterController::class, 'update']);
    Route::patch('/{id}', [PrinterController::class, 'patch']);
    Route::delete('/{id}', [PrinterController::class, 'delete']);
});


Route::prefix('cartridges')->group(function () {
    Route::get('/', [CartridgesController::class, 'index']);
    Route::post('/', [CartridgesController::class, 'store']);
    Route::get('/{id}', [CartridgesController::class, 'show']);
    Route::put('/{id}', [CartridgesController::class, 'update']);
    Route::patch('/{id}', [CartridgesController::class, 'patch']);
    Route::delete('/{id}', [CartridgesController::class, 'delete']);
});


Route::prefix('employees')->group(function () {
    Route::get('/', [EmployeeController::class, 'index']);
    Route::post('/', [EmployeeController::class, 'store']);
    Route::get('/{id}', [EmployeeController::class, 'show']);
    Route::put('/{id}', [EmployeeController::class, 'update']);
    Route::patch('/{id}', [EmployeeController::class, 'patch']);
    Route::delete('/{id}', [EmployeeController::class, 'delete']);
});


Route::prefix('tickets')->group(function () {
    Route::get('/', [TicketController::class, 'index']);
    Route::post('/', [TicketController::class, 'store']);
    Route::get('/{id}', [TicketController::class, 'show']);
    Route::put('/{id}', [TicketController::class, 'update']);
    Route::patch('/{id}', [TicketController::class, 'patch']);
    Route::delete('/{id}', [TicketController::class, 'delete']);
});


Route::prefix('cartridge-installations')->group(function () {
    Route::get('/', [CartridgeInstallationsController::class, 'index']);
    Route::post('/', [CartridgeInstallationsController::class, 'store']);
    Route::get('/{id}', [CartridgeInstallationsController::class, 'show']);
    Route::put('/{id}', [CartridgeInstallationsController::class, 'update']);
    Route::delete('/{id}', [CartridgeInstallationsController::class, 'delete']);
});