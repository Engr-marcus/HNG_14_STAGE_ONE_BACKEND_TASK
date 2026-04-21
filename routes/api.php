<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('profiles')->group(function () {
    Route::post('/', [ProfileController::class, 'store']);
    Route::get('/', [ProfileController::class, 'index']);
    Route::get('/{id}', [ProfileController::class, 'show']);
    Route::delete('/{id}', [ProfileController::class, 'destroy']);
});

//test route
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
