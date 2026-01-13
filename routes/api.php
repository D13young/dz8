<?php

use App\Http\Controllers\API\AuthorController;
use Illuminate\Support\Facades\Route;

Route::prefix('authors')->group(function () {
    Route::get('', [AuthorController::class, 'index']);
    Route::post('', [AuthorController::class, 'store']);
    Route::get('{author}', [AuthorController::class, 'show']);
    Route::put('{author}', [AuthorController::class, 'update']);
    Route::patch('{author}', [AuthorController::class, 'update']);
    Route::delete('{author}', [AuthorController::class, 'destroy']);
});

