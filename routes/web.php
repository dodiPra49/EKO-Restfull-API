<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\UserController;
use App\Http\Middleware\RedirectIfWebApiAuthenticated;
use App\Http\Middleware\WebApiAuth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(RedirectIfWebApiAuthenticated::class)->group(function () {
  Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
  Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
  Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
  Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware(WebApiAuth::class)->group(function () {
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

  Route::get('/profile', [UserController::class, 'profile'])->name('profile');
  Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

  Route::get('/users', [UserController::class, 'index'])->name('users.index');
  Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
  Route::post('/users', [UserController::class, 'store'])->name('users.store');
  Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
  Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
  Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
  Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});