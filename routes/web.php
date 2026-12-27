<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Middleware\NoIndex;
use App\Models\Project;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin (admin.reneruts.be)
|--------------------------------------------------------------------------
|
| Registered first, so the domain-bound routes win over the public routes
| for requests that arrive on the admin host.
|
*/
Route::domain(config('portfolio.admin_domain'))
    ->name('admin.')
    ->middleware(NoIndex::class)
    ->group(function () {
        Route::middleware('guest')->group(function () {
            Route::get('/login', [LoginController::class, 'create'])->name('login');
            Route::post('/login', [LoginController::class, 'store'])
                ->middleware('throttle:5,1')
                ->name('login.store');
        });

        Route::middleware('auth')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.projects.index'))->name('home');
            Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

            Route::resource('projects', ProjectController::class)->except('show');
            Route::resource('events', EventController::class)->except('show');
        });
    });

/*
|--------------------------------------------------------------------------
| Public site (reneruts.be)
|--------------------------------------------------------------------------
*/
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
        ],
        [
            'loc' => '/projecten',
            'lastmod' => '2026-11-30',
            'priority' => '0.8',
            'changefreq' => 'monthly',
        ],
        [
            'loc' => '/en/projects',
            'lastmod' => '2026-11-30',
            'priority' => '0.8',
            'changefreq' => 'monthly',
        ],
        [
            'loc' => '/evenementen',
            'lastmod' => '2026-11-30',
            'priority' => '0.6',
            'changefreq' => 'monthly',
        ],
        [
            'loc' => '/en/events',
            'lastmod' => '2026-11-30',
            'priority' => '0.6',
            'changefreq' => 'monthly',
        ],
    ];
    Project::query()->published()->get()->each(function (Project $project) use (&$urls): void {
        foreach (['/projecten/', '/en/projects/'] as $prefix) {
            $urls[] = [
                'loc' => $prefix . $project->slug,
                'lastmod' => $project->updated_at->toDateString(),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }
    });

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

Route::get('/projecten', [PortfolioController::class, 'projects'])
    ->defaults('locale', 'nl')
    ->name('projects.nl');

Route::get('/en/projects', [PortfolioController::class, 'projects'])
    ->defaults('locale', 'en')
    ->name('projects.en');

Route::get('/projecten/{slug}', [PortfolioController::class, 'project'])
    ->defaults('locale', 'nl')
    ->name('projects.show.nl');

Route::get('/en/projects/{slug}', [PortfolioController::class, 'project'])
    ->defaults('locale', 'en')
    ->name('projects.show.en');

Route::get('/evenementen', [PortfolioController::class, 'events'])
    ->defaults('locale', 'nl')
    ->name('events.nl');

Route::get('/en/events', [PortfolioController::class, 'events'])
    ->defaults('locale', 'en')
    ->name('events.en');
