<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegulationController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
Route::get('/pengurus', [ProfileController::class, 'board'])->name('board');

Route::get('/rs-anggota', [HospitalController::class, 'index'])->name('hospitals.index');
Route::get('/rs-anggota/{hospital:slug}', [HospitalController::class, 'show'])->name('hospitals.show');

Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/kegiatan', [EventController::class, 'index'])->name('events.index');
Route::get('/kegiatan/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/regulasi', [RegulationController::class, 'index'])->name('regulations.index');
Route::get('/regulasi/{regulation}/unduh', [RegulationController::class, 'download'])->name('regulations.download');

Route::get('/kontak', [ContactController::class, 'show'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

require __DIR__.'/admin.php';
