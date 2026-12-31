<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

Route::resource('users', UsersController::class)->only('index')->names('users');
