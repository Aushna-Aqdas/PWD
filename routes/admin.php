<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PwdpinfoController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserControlller;
Route::get('/home1', [HomeController::class, 'aindex'])->name('home1');