<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::get('/detail', function () {
    return view('detail'); // resources/views/detail.blade.php
});
Route::get('/galeri', function () {
    return view('galeri'); // resources/views/detail.blade.php
});
Route::get('/about', function () {
    return view('about'); // resources/views/detail.blade.php
});
Route::get('/create', function () {
    return view('create'); // resources/views/detail.blade.php
});