<?php

use Illuminate\Support\Facades\Route;
use Modules\SLA\Http\Controllers\SLAController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('slas', SLAController::class)->only('index')->names('sla');
});
