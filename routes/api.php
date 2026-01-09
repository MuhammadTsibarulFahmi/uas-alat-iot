<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlatKesehatanApiController;

Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});

Route::prefix('alat')->group(function () {
    Route::get('/', [AlatKesehatanApiController::class, 'index']);
    Route::post('/', [AlatKesehatanApiController::class, 'store']);
    Route::get('/{alat}', [AlatKesehatanApiController::class, 'show']);
    Route::put('/{alat}', [AlatKesehatanApiController::class, 'update']);
    Route::delete('/{alat}', [AlatKesehatanApiController::class, 'destroy']);
});
