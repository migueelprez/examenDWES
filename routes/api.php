<?php

use App\Http\Controllers\ContactoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API REST de contactos: /api/contactos
// Genera: GET (index), POST (store), GET/{id} (show), PUT/PATCH/{id} (update), DELETE/{id} (destroy)
Route::apiResource('contactos', ContactoController::class)->names('api.contactos');
