<?php

use Illuminate\Support\Facades\Route;
use Modules\Categories\Http\Controllers\CategoryController;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});
