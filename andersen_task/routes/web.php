<?php

use App\Http\Controllers\MessageController;

Route::get('/contact-form', [MessageController::class, 'index'])->name('contact.form');

Route::post('/contact-form', [MessageController::class, 'store'])->name('contact.store');