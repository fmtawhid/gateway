<?php

use App\Http\Controllers\Marchant\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Marchant\SettingController;


Route::prefix('merchant')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('merchant.index');
    
});




