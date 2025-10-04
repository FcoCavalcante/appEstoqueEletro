<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EstoqueController;

// Rotas API para estoque (CRUD)
Route::apiResource('estoque', EstoqueController::class);
