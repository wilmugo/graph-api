<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NodeController;

Route::prefix('v1')->group(function () {
    // Node endpoints
    Route::get('/nodes', [NodeController::class, 'index']);
    Route::post('/nodes', [NodeController::class, 'store']);
    Route::get('/nodes/{id}', [NodeController::class, 'show']);
    Route::get('/nodes/{id}/children', [NodeController::class, 'children']);
    Route::delete('/nodes/{id}', [NodeController::class, 'destroy']);
});
