<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');
Route::get('/search', fn () => view('landing'))->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard');
    Route::get('/learning', fn () => view('dashboard.index'))->name('learning.index');
    Route::get('/interview', fn () => view('dashboard.index'))->name('interview.index');
    Route::get('/portfolio', fn () => view('dashboard.index'))->name('portfolio.index');
    Route::get('/resume', fn () => view('dashboard.index'))->name('resume.index');
    Route::get('/jobs', fn () => view('dashboard.index'))->name('jobs.index');
    Route::get('/tracer', fn () => view('dashboard.index'))->name('tracer.index');
    Route::get('/company/jobs', fn () => view('dashboard.index'))->name('company.jobs.index');
    Route::get('/school/tracer', fn () => view('dashboard.index'))->name('school.tracer.index');
    Route::get('/admin/users', fn () => view('dashboard.index'))->name('admin.users.index');
});
