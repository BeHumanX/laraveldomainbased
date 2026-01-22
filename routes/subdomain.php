<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IdentifySubdomain;


Route::domain(env('APP_DOMAIN2'))->group(function () {
    Route::get('/', function () {
        return view('sub.home');
    });
});