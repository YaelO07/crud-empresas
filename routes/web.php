<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;

Route::get('/', fn() => redirect()->route('empresas.index'));
Route::resource('empresas', EmpresaController::class);