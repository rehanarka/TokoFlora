<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintJobController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/check-print-job', [PrintJobController::class, 'check']);
Route::post('/mark-printed', [PrintJobController::class, 'markPrinted']);