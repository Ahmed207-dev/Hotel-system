<?php

use App\Http\Controllers\manager\api\ManagerApiRoomsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/rooms', [ManagerApiRoomsController::class, 'index'])->middleware('auth:sanctum');
