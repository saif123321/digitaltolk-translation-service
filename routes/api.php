<?php 
// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TranslationController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/translations',        [TranslationController::class, 'index']);
    Route::post('/translations',       [TranslationController::class, 'store']);
    Route::get('/translations/export', [TranslationController::class, 'export']);
    Route::get('/translations/{translation}',  [TranslationController::class, 'show']);
    Route::put('/translations/{translation}',  [TranslationController::class, 'update']);
});
 