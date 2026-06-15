<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('peserta.welcome');
})->name('welcome');

Route::get('/role', function () {
    return view('peserta.role');
})->name('role');

Route::get('/pin', function () {
    return view('peserta.pin');
})->name('pin');

Route::post('/loading', function () {
    return view('peserta.loading');
})->name('loading');

Route::get('/quiz', function () {
    return view('peserta.quiz');
})->name('quiz');

Route::get('/pengajar/login', function () {
    return view('pengajar.login');
})->name('pengajar.login');

Route::get('/pengajar/register', function () {
    return view('pengajar.register');
})->name('pengajar.register');

Route::get('/pengajar/dashboard', function () {
    return view('pengajar.dashboard');
})->name('pengajar.dashboard');

Route::get('/pengajar/soal', function () {
    return view('pengajar.daftar-soal');
})->name('pengajar.soal');

Route::get('/pengajar/buat-soal', function () {
    return view('pengajar.buat-soal');
})->name('pengajar.buat-soal');

Route::get('/pengajar/generate-kode', function () {
    return view('pengajar.kode-quiz');
})->name('pengajar.kode');