<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BreweryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Qui vengono definite tutte le route API dell'applicazione.
| Le route protette utilizzano il middleware 'auth:sanctum' per richiedere
| l'autenticazione tramite token.
|
*/

// Route pubbliche (non richiedono autenticazione)
Route::post('/login', [AuthController::class, 'login']);

// Route protette (richiedono autenticazione tramite token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // API per le breweries
    Route::get('/breweries', [BreweryController::class, 'index']);
    Route::get('/breweries/{id}', [BreweryController::class, 'show']);
});
