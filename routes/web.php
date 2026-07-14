<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tryout;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TryoutController;

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('/', [HomeController::class, 'index']);

Route::get('/register', [RegisterController::class, 'showRegisterForm']);
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
    
Route::get(
    '/paket',
    [PaketController::class, 'index']
)->name('paket');

Route::middleware('auth')->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/tryout',
        [TryoutController::class, 'index']
    );

    Route::post(
        '/tryout/submit',
        [TryoutController::class, 'submit']
    );

    Route::get(
        '/hasil-saya',
        [TryoutController::class, 'hasilSaya']
    );

    Route::get(
        '/profil',
        [ProfileController::class, 'index']
    );

    Route::get(
        '/profil/edit',
        [ProfileController::class, 'edit']
    )->name('profil.edit');

    Route::post(
        '/profil/update',
        [ProfileController::class, 'update']
    )->name('profil.update');

});