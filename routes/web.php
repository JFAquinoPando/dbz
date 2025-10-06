<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/personajes', function () {
    return [

    ];
});

"php artisan make:model Personaje -m";