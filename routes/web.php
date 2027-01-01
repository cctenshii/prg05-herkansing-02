<?php

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\ElementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/home', 'home')->name('home');
Route::view('/about-us', 'about-us')->name('about-us');
Route::view('/contact', 'contact')->name('contact');

Route::resource('characters', CharacterController::class);
Route::resource('elements', ElementController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/characters', [App\Http\Controllers\AdminCharacterController::class, 'index'])
        ->name('admin.characters.index');

    Route::post('/admin/characters/{character}/toggle', [App\Http\Controllers\AdminCharacterController::class, 'togglePublic'])
        ->name('admin.characters.toggle');
});

require __DIR__ . '/auth.php';
