<?php

use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Gestion de Caisse
|--------------------------------------------------------------------------
|
| Toutes les routes protégées nécessitent un token Sanctum :
|   Authorization: Bearer {token}
|
*/

// ── Authentification (publique) ──────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// ── Routes protégées par Sanctum ─────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');

    // Produits
    Route::apiResource('products', ProductController::class)->names('api.products');

    // Ventes
    Route::get('/sales', [SaleController::class, 'index'])->name('api.sales.index');
    Route::post('/sales', [SaleController::class, 'store'])->name('api.sales.store');

    // Endpoints IA / Chatbot
    Route::prefix('ai')->name('api.ai.')->group(function () {
        Route::get('/sales/today',   [AiController::class, 'salesToday'])->name('sales.today');
        Route::get('/sales/month',   [AiController::class, 'salesMonth'])->name('sales.month');
        Route::get('/top-products',  [AiController::class, 'topProducts'])->name('top-products');
        Route::get('/low-stock',     [AiController::class, 'lowStock'])->name('low-stock');
    });
});
