<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\CulinaryController;
use App\Http\Controllers\TourismPackageController;
use App\Http\Controllers\CulturalEventController;
use App\Http\Controllers\SouvenirController;
use App\Http\Controllers\PhotoGalleryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDestinationController;
use App\Http\Controllers\Admin\AdminAccommodationController;
use App\Http\Controllers\Admin\AdminCulinaryController;
use App\Http\Controllers\Admin\AdminTourismPackageController;
use App\Http\Controllers\Admin\AdminCulturalEventController;
use App\Http\Controllers\Admin\AdminSouvenirController;
use App\Http\Controllers\Admin\AdminPhotoGalleryController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PublicAuthController;
use App\Http\Controllers\LanguageController;

// Public auth
Route::get('login', [PublicAuthController::class, 'showLoginForm'])->name('public.login');
Route::post('login', [PublicAuthController::class, 'login'])->name('public.login.post');
Route::get('register', [PublicAuthController::class, 'showRegisterForm'])->name('public.register');
Route::post('register', [PublicAuthController::class, 'register'])->name('public.register.post');
Route::post('logout', [PublicAuthController::class, 'logout'])->name('public.logout')->middleware('auth');

// Admin auth
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

// Language switch
Route::get('lang/{locale}', [LanguageController::class, 'setLocale'])->name('lang.switch');

// Admin Routes (protected - only admin/staff)
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\CheckAdminRole::class, \App\Http\Middleware\EnsureUserCanManageModule::class])->group(function () {
	Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
	Route::resource('destinations', AdminDestinationController::class, ['as' => 'admin']);
	Route::resource('accommodations', AdminAccommodationController::class, ['as' => 'admin']);
	Route::resource('culinary', AdminCulinaryController::class, ['as' => 'admin']);
	Route::resource('packages', AdminTourismPackageController::class, ['as' => 'admin']);
	Route::resource('events', AdminCulturalEventController::class, ['as' => 'admin']);
	Route::resource('souvenirs', AdminSouvenirController::class, ['as' => 'admin']);
	Route::resource('gallery', AdminPhotoGalleryController::class, ['as' => 'admin', 'parameters' => ['gallery' => 'photo']]);
});

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{destination}', [DestinationController::class, 'show'])->name('destinations.show');

// Accommodations
Route::get('/accommodations', [AccommodationController::class, 'index'])->name('accommodations.index');
Route::get('/accommodations/{accommodation}', [AccommodationController::class, 'show'])->name('accommodations.show');

// Culinary Places
Route::get('/culinary', [CulinaryController::class, 'index'])->name('culinary.index');
Route::get('/culinary/{culinary_place}', [CulinaryController::class, 'show'])->name('culinary.show');

// Tourism Packages
Route::get('/packages', [TourismPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{tourism_package}', [TourismPackageController::class, 'show'])->name('packages.show');

// Cultural Events
Route::get('/events', [CulturalEventController::class, 'index'])->name('events.index');
Route::get('/events/{cultural_event}', [CulturalEventController::class, 'show'])->name('events.show');

// Souvenirs
Route::get('/souvenirs', [SouvenirController::class, 'index'])->name('souvenirs.index');
Route::get('/souvenirs/{souvenir}', [SouvenirController::class, 'show'])->name('souvenirs.show');

// Photo Gallery
Route::get('/gallery', [PhotoGalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery}', [PhotoGalleryController::class, 'show'])->name('gallery.show');
Route::post('/gallery/{gallery}/like', [PhotoGalleryController::class, 'like'])->name('gallery.like');

