<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\JournalController as AdminProjectController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\JournalController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', HomeController::class)->name('home');
Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{journal:slug}', [JournalController::class, 'show'])->name('journal.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('commission.index');
Route::get('/gallery/{gallery:slug}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/about', [PageController::class, 'contact'])->name('contact');

// Admin auth
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login']);
});

// Admin panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('journals', AdminProjectController::class)->except('show');
    Route::resource('journals.photos', AdminPhotoController::class)->shallow()->except(['index', 'show']);
//    Route::resource('commissions', AdminCommissionController::class)->except('show');
//    Route::resource('commissions.photo', AdminCommissionController::class)->shallow()->except(['index', 'show']);
    Route::get('/pages/{page:slug}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page:slug}', [AdminPageController::class, 'update'])->name('pages.update');
    Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
});
