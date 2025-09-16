<?php

use App\Livewire\Home;
use App\Livewire\PropertyShow;
use App\Livewire\GuestBookings;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Livewire\BookingRecap;
use App\Livewire\OwnerDashboard;


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//Je sors ma route index du chemin /properties
Route::get('/', Home::class)->name('home');

//Je crée ma route pour l'espace Vacancier
Route::get('/mon-espace', GuestBookings::class)->middleware(['auth', 'vacancier'])->name('guest.bookings');
//Je crée ma route vers le dashboard du propriétaire
Route::get('/dashboard', OwnerDashboard::class)->middleware(['auth', 'proprietaire'])->name('dashboard');
//Je crée ma route vers le recap de la réservation
Route::get('/bookings/{booking}/recap', BookingRecap::class)->middleware(['auth', 'proprietaire'])->name('bookings.recap');


Route::resource('properties', PropertyController::class)->except(['index', 'show', 'search'])->middleware(['auth', 'proprietaire']);
Route::resource('bookings', BookingController::class)->middleware('auth');

//Je crée ma route show à part car visible en public:
Route::get('/properties/{property}', PropertyShow::class)->name('properties.show');