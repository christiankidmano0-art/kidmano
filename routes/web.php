<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Default route (welcome page)
Route::get('/', function () {
    return view('welcome');
});

// 🔐 LOGIN ROUTES
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

// 📝 REGISTER ROUTES
Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
Route::post('/register', [RegisterController::class, 'register']);

// 🏠 DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
