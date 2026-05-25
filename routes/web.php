<?php

use App\Http\Controllers\ContactoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactoController::class, 'index'])->name('contactos.index');
Route::resource('contactos', ContactoController::class)->except('index');
