<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reportes', [App\Http\Controllers\ReporteViewController::class, 'index'])->name('reportes.index');