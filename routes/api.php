<?php

use App\Http\Controllers\Api\WorkItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/work-items', [WorkItemController::class, 'index']);
Route::post('/work-items', [WorkItemController::class, 'store']);
