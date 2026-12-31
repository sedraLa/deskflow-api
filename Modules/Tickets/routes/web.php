<?php

use Illuminate\Support\Facades\Route;
use Modules\Tickets\Http\Controllers\TicketsController;

Route::resource('tickets', TicketsController::class)->only('index')->names('tickets');
