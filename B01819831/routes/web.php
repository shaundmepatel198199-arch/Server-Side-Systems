<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('movies', MovieController::class)->except(['index', 'show']);
});


Route::resource('movies', MovieController::class)->only(['index', 'show']);
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('directors', DirectorController::class)
    ->middleware(['auth']);

Route::resource('actors', ActorController::class)
    ->middleware(['auth', 'verified']);

Route::post('/reviews', [ReviewController::class, 'store'])
    ->middleware(['auth'])->name('reviews.store');

Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
    ->middleware(['auth', 'admin'])->name('reviews.destroy');

require __DIR__.'/auth.php';
