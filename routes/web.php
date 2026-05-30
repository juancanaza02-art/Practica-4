<?php

use App\Http\Controllers\NotaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/notas');
Route::resource('notas', NotaController::class);
