<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::post('/chat', ChatController::class)->middleware('throttle:ai-chat');

Route::prefix('recommendations')->group(function () {
    Route::get('/user/{userId}', [RecommendationController::class, 'user']);
    Route::get('/item/{productId}', [RecommendationController::class, 'item']);
    Route::get('/export/interactions', [RecommendationController::class, 'exportInteractions']);
    Route::get('/export/products', [RecommendationController::class, 'exportProducts']);
});
