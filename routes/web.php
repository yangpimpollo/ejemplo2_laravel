<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculadoraController;

Route::get('laravel 13', function () { return view('welcome'); });

Route::get('/', function () { return view('home'); });
Route::get('menu', function () { return view('menu'); });
Route::get('login', [App\Http\Controllers\AnimalController::class, 'index']);
Route::post('login', [App\Http\Controllers\AnimalController::class, 'login']);





Route::get('ejercicio1', [CalculadoraController::class, 'index']);
Route::post('ejercicio1', [CalculadoraController::class, 'calcular']);
Route::get('ejercicio2', function () { return view('ejercicios.ejercicio2'); });
Route::get('ejercicio3', function () { return view('ejercicios.ejercicio3'); });