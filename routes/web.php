<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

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

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/statistik', [HomeController::class, 'statistik'])->name('statistik');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/berita/{berita:slug}', [HomeController::class, 'showBerita'])->name('berita.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Admin Routes
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Profile Routes
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    
    // Statistics Routes
    Route::get('/statistik', [AdminController::class, 'statistik'])->name('admin.statistik');
    Route::get('/statistik/create', [AdminController::class, 'createStatistik'])->name('admin.statistik.create');
    Route::post('/statistik', [AdminController::class, 'storeStatistik'])->name('admin.statistik.store');
    Route::get('/statistik/{statistik}/edit', [AdminController::class, 'editStatistik'])->name('admin.statistik.edit');
    Route::put('/statistik/{statistik}', [AdminController::class, 'updateStatistik'])->name('admin.statistik.update');
    Route::delete('/statistik/{statistik}', [AdminController::class, 'destroyStatistik'])->name('admin.statistik.destroy');
    
    // News Routes
    Route::get('/berita', [AdminController::class, 'berita'])->name('admin.berita');
    Route::get('/berita/create', [AdminController::class, 'createBerita'])->name('admin.berita.create');
    Route::post('/berita', [AdminController::class, 'storeBerita'])->name('admin.berita.store');
    Route::get('/berita/{berita}/edit', [AdminController::class, 'editBerita'])->name('admin.berita.edit');
    Route::put('/berita/{berita}', [AdminController::class, 'updateBerita'])->name('admin.berita.update');
    Route::delete('/berita/{berita}', [AdminController::class, 'destroyBerita'])->name('admin.berita.destroy');
    Route::post('/berita/{berita}/toggle-publish', [AdminController::class, 'togglePublishBerita'])->name('admin.berita.toggle-publish');
});