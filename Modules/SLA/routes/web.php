<?php

use Illuminate\Support\Facades\Route;
use Modules\SLA\Http\Controllers\SLAController;

Route::resource('slas', SLAController::class)->only('index')->names('sla');
