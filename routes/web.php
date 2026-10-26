<?php 

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
App::setLocale('nl');
return view('landing');
})->name('home.nl');

Route::get('/en', function () {
App::setLocale('en');
return view('landing');
})->name('home.en');