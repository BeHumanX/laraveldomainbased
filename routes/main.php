<?php
use Illuminate\Support\Facades\Route;

Route::domain(env('APP_DOMAIN'))->group(function () {
    Route::get('/', function () {
        return view('main.home');
    });
});