<?php

use Illuminate\Support\Facades\Route;
use Modules\Integrations\Http\Controllers\IntegrationsController;

Route::resource('integrations', IntegrationsController::class)->only('index')->names('integrations');
