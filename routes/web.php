<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Static pages (converted from HTML)
Route::get('/{slug}', [PageController::class, 'page'])
    ->where('slug', 'about|services|industries|contact|implementation|experience|solutions|why-choose-us')
    ->name('page');

// Admin dashboard protected by Breeze / Laravel auth + role check
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    // Contacts CRUD for admin
    Route::resource('contacts', \App\Http\Controllers\ContactController::class, ['as' => 'admin']);
});
