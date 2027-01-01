<?php

use Illuminate\Support\Facades\Route;
use Modules\Tickets\Http\Controllers\TicketsController;

Route::middleware(['auth:sanctum', 'tenant'])->prefix('v1')->group(function () {
    Route::apiResource('tickets', TicketsController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->names('tickets');
});
