<?php

use Illuminate\Support\Facades\Route;
use Modules\Departments\Http\Controllers\DepartmentsController;

Route::resource('departments', DepartmentsController::class)->only('index')->names('departments');
