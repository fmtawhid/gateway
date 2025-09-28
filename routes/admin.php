<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MerchantsController;



Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');



Route::prefix('admin/merchants')->name('admin.merchant.')->group(function () {
    Route::get('/', [MerchantsController::class, 'index'])->name('list');
    Route::get('/create', [MerchantsController::class, 'create'])->name('create');
    Route::post('/store', [MerchantsController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [MerchantsController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [MerchantsController::class, 'update'])->name('update');
    Route::delete('/{id}/destroy', [MerchantsController::class, 'destroy'])->name('destroy');
});
