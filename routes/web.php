<?php

use App\Http\Controllers\ExploreController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ProfileViewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomieProfileController;
use App\Http\Middleware\EnsureRoomieProfile;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('dashboard', '/explorar')->name('dashboard');

    Route::get('perfil/crear', [RoomieProfileController::class, 'create'])->name('roomie-profile.create');
    Route::post('perfil', [RoomieProfileController::class, 'store'])->name('roomie-profile.store');

    Route::middleware(EnsureRoomieProfile::class)->group(function () {
        Route::get('explorar', [ExploreController::class, 'index'])->name('explore');
        Route::get('perfiles/{roomieProfile}', [ProfileViewController::class, 'show'])->name('profiles.show');
        Route::post('perfiles/{roomieProfile}/interes', [InterestController::class, 'store'])->name('profiles.interest');
        Route::post('perfiles/{roomieProfile}/reportar', [ReportController::class, 'store'])->name('profiles.report');
        Route::get('matches', [MatchController::class, 'index'])->name('matches.index');
        Route::get('mi-perfil', [RoomieProfileController::class, 'edit'])->name('roomie-profile.edit');
        Route::put('mi-perfil', [RoomieProfileController::class, 'update'])->name('roomie-profile.update');
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
