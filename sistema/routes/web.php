<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/condicional/{nota}', function ($nota) {
    return view('estructuras.condicional', compact('nota'));
});

Route::get('/switch/{dia}', function ($dia) {
    return view('estructuras.switch', compact('dia'));
});

Route::get('/foreach', function () {
    $frutas=["manzana", "melon", "kiwi", "uvas"];
    return view('estructuras.foreach', compact('frutas'));
});

Route::get('/categoria', function () {
    return view('categoria');
});

Route::get('/contacto', function () {
    return view('contacto');
});