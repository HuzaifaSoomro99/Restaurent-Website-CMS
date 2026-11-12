
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MenuController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Restaurant Menu
Route::get('/restaurant-menu', [MenuController::class, 'restaurant'])
    ->name('menu.restaurant');

// Take Away Menu
Route::get('/takeaway-menu', [MenuController::class, 'takeaway'])
    ->name('menu.takeaway');

// Reservation
Route::get('/reservation', [
    ReservationController::class,
    'create'
])->name('reservation.create');

Route::post('/reservation', [
    ReservationController::class,
    'store'
])->middleware('throttle:5,1')
  ->name('reservation.store');

// Contact
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::post('/contact', [
    ContactController::class,
    'store'
])->middleware('throttle:5,1')
  ->name('contact.store');

// Gallery
Route::get('/gallery', [GalleryController::class, 'index'])
    ->name('gallery');

// Admin
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    });
