<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Panel;

//Part publica
Route::get('/', HomeController::Class)->name('home');

//Ruta etiquetas detalle
Route::get('/etiquetes/{label}', [LabelController::class, 'show'])
    ->whereNumber('label')
    ->name('labels.show');

Route::view('/accedir', 'auth.login')->name('login');

Route::view('/registre', 'auth.register')->name('register');


//Prefijo panel
Route::prefix('panell')->name('panel.')->group(function () {
    Route::redirect('/', '/panell/etiquetes')->name('index');

    Route::get('/etiquetes', [Panel\LabelController::Class, 'index'])
        ->name('labels.index');
});

