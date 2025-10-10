<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintJobController;

Route::get('/check-print-job', [PrintJobController::class, 'check']);
Route::post('/mark-printed', [PrintJobController::class, 'markPrinted']);
