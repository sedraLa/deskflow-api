<?php

use Illuminate\Support\Facades\Route;
use Modules\Companies\Http\Controllers\CompaniesController;

Route::resource('companies', CompaniesController::class)->only('index')->names('companies');
