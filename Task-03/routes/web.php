<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

Route::get('/', [FormController::class, 'showForm'])->name('form.show');
Route::post('/form-submit', [FormController::class, 'handleForm'])->name('form.submit');
Route::get('/confirmation', [FormController::class, 'confirmation'])->name('form.confirmation');
