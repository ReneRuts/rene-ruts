<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    // YYYY-MM-DD
    $urls = [
        [
            'loc' => '/',
            'lastmod' => '2026-10-26',
            'priority' => '1.0',
            'changefreq' => 'yearly',
        ],
        [
            'loc' => '/en',
            'lastmod' => '2026-10-26',
            'priority' => '1.0',
            'changefreq' => 'yearly',
        ]
    ];
    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
});

Route::get('/', function () {
    App::setLocale('nl');
    return view('landing');
})->name('home.nl');

Route::get('/en', function () {
    App::setLocale('en');
    return view('landing');
})->name('home.en');
