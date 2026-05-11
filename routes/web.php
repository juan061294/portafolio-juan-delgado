<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;


//rutas del controlador

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send');