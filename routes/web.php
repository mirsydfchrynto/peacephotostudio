<?php

use Illuminate\Support\Facades\Route;

// 🏠 Halaman Awal
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 📷 Homepage
Route::get('/homepage', function () {
    return view('homepage');
})->name('homepage');

// 📁 Kategori Booking
Route::get('/kategori', function () {
    return view('kategori');
})->name('kategori');

// 📸 Kategori: Prewedding
Route::get('/kategori/prewed', function () {
    return view('kategori.prewed');
})->name('kategori.prewed');

// // 👥 Kategori: Group Session
// Route::get('/kategori/group', function () {
//     return view('kategori.group');
// })->name('kategori.group');

// // 👶 Kategori: Baby Smash Cake
// Route::get('/kategori/baby', function () {
//     return view('kategori.baby');
// })->name('kategori.baby');

// // ℹ️ Halaman Info & Sosial Media
// Route::get('/info-more', function () {
//     return view('info-more');
// })->name('info.more');
