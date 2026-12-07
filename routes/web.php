<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\SiteController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about/{slug}', 'page')->name('page');
    Route::get('/programs', 'programs')->name('programs.index');
    Route::get('/programs/{slug}', 'program')->name('programs.show');
    foreach (Post::URLS as $type => $url) {
        Route::get("/{$url}", 'posts')->defaults('type', $type)->name("{$url}.index");
        Route::get("/{$url}/{slug}", 'post')->defaults('type', $type)->name("{$url}.show");
    }
    Route::get('/team', 'team')->name('team');
    Route::get('/message/{person}', 'message')->name('message');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/gallery/{album}', 'album')->name('album');
    Route::get('/downloads', 'downloads')->name('downloads');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendInquiry')->middleware('throttle:5,10')->name('contact.send');
    Route::get('/search', 'search')->middleware('throttle:30,1')->name('search');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'show'])->middleware('guest')->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:6,1']);

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('settings', [DashboardController::class, 'settings'])->name('settings');
        Route::post('settings', [DashboardController::class, 'saveSettings']);
        Route::post('cache', [DashboardController::class, 'clearCache'])->name('cache');

        Route::controller(ResourceController::class)->prefix('{resource}')->name('resource.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::put('{id}', 'update')->whereNumber('id')->name('update');
            Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
        });
    });
});
