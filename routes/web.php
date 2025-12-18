<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/gallery', function () {
    return view('pages.gallery');
})->name('gallery');

Route::get('/paket', function () {
    return view('pages.paket');
})->name('paket');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');