<?php

use App\Http\Controllers\PrinterController;
use Illuminate\Support\Facades\Route;

Route::prefix('printers')->group(function () {
    Route::get('/', [PrinterController::class, 'index']);
    Route::post('/', [PrinterController::class, 'store']);
    Route::get('/{id}', [PrinterController::class, 'show']);
    Route::put('/{id}', [PrinterController::class, 'update']);
    Route::patch('/{id}', [PrinterController::class, 'patch']);
    Route::delete('/{id}', [PrinterController::class, 'delete']);


});
