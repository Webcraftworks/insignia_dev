<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesignController;

Route::middleware('auth')->post(
    '/designs/save',
    [DesignController::class, 'save']
)->name('api.designs.save');
