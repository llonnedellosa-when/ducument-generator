<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', [ReportController::class, 'index']);
Route::post('/generate', [ReportController::class, 'generate']);
Route::get('/download', [ReportController::class, 'download']);