<?php

use Illuminate\Support\Facades\Route;

// Serve the Vue 3 SPA for all web routes
Route::get('/{any?}', fn() => view('index'))->where('any', '.*')->name('spa');

