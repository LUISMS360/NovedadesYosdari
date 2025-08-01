<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\CarritoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


