<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Route Halaman Utama & Tentang Kami
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

// Route Katalog Portofolio & Halaman Detail Proyek berbasis Slug
Route::get('/portfolios', [PortfolioController::class, 'index'])->name('portfolios.index');
Route::get('/portfolios/{slug}', [PortfolioController::class, 'show'])->name('portfolios.show');

// Route Pemrosesan Form Kontak / Inquiry (HTTP POST)
Route::post('/inquiries', [InquiryController::class, 'store'])->middleware('throttle:3,1')->name('inquiries.store');