<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Sprint 004: the root route renders the FGL Nexus dashboard directly.
| The platform has no authentication package installed yet, so this
| route is intentionally public with no middleware. Once an auth
| strategy is defined for the project, this route will be revisited.
|
*/

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
