<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/search', function () {
    return view('landing');
})->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('landing'))->name('login');
    Route::get('/register', fn () => view('landing'))->name('register');
});

Route::post('/logout', function () {
    return redirect()->route('landing');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('landing'))->name('dashboard');
    Route::get('/learning', fn () => view('landing'))->name('learning.index');
    Route::get('/interview', fn () => view('landing'))->name('interview.index');
    Route::get('/portfolio', fn () => view('landing'))->name('portfolio.index');
    Route::get('/resume', fn () => view('landing'))->name('resume.index');
    Route::get('/jobs', fn () => view('landing'))->name('jobs.index');
    Route::get('/tracer', fn () => view('landing'))->name('tracer.index');
    Route::get('/company/jobs', fn () => view('landing'))->name('company.jobs.index');
    Route::get('/school/tracer', fn () => view('landing'))->name('school.tracer.index');
    Route::get('/admin/users', fn () => view('landing'))->name('admin.users.index');
});
