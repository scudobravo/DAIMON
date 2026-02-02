<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Qui vengono definite le route web dell'applicazione.
| Per questa applicazione, utilizziamo principalmente route web per
| il frontend di test.
|
*/

Route::get('/', function () {
    return view('welcome');
});
