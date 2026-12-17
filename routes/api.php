<?php

use App\Http\Controllers\Api\NegaraController;
use Illuminate\Support\Facades\Route;

Route::get('/negara', [NegaraController::class, 'index']);
Route::get('/negara/{negara}', [NegaraController::class, 'show']);
