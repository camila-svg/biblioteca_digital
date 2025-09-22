<?php
use App\Http\Controllers\LibroController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Http\Request;
Route::apiResource('libros', LibroController::class);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('prestamos', PrestamoController::class);
























