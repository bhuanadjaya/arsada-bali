<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BoardDivisionController;
use App\Http\Controllers\Admin\BoardMemberController;
use App\Http\Controllers\Admin\BoardPeriodController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\HospitalArticleController;
use App\Http\Controllers\Admin\HospitalController;
use App\Http\Controllers\Admin\RegulationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserTokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('masuk', [AuthController::class, 'create'])->name('login');
        Route::post('masuk', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::middleware(['auth', 'panel'])->group(function () {
        Route::post('keluar', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        // Berita ARSADA (admin & editor)
        Route::resource('berita', ArticleController::class)
            ->parameters(['berita' => 'article'])->except('show')->names('articles');

        // Moderasi berita RS (admin & editor)
        Route::get('berita-rs', [HospitalArticleController::class, 'index'])->name('hospital-articles.index');
        Route::post('berita-rs/moderasi', [HospitalArticleController::class, 'moderate'])->name('hospital-articles.moderate');
        Route::get('berita-rs/{article}', [HospitalArticleController::class, 'show'])->name('hospital-articles.show');
        Route::delete('berita-rs/{article}', [HospitalArticleController::class, 'destroy'])->name('hospital-articles.destroy');

        Route::resource('kegiatan', EventController::class)
            ->parameters(['kegiatan' => 'event'])->except('show')->names('events');

        Route::resource('regulasi', RegulationController::class)
            ->parameters(['regulasi' => 'regulation'])->except('show')->names('regulations');

        Route::get('pesan', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('pesan/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::delete('pesan/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        // Khusus admin
        Route::middleware('can:manage-settings')->group(function () {
            Route::resource('rumah-sakit', HospitalController::class)
                ->parameters(['rumah-sakit' => 'hospital'])->except(['show', 'destroy'])->names('hospitals');

            Route::resource('pengurus', BoardPeriodController::class)
                ->parameters(['pengurus' => 'period'])->except('show')->names('board.periods');
            Route::post('pengurus/{period}/bidang', [BoardDivisionController::class, 'store'])->name('board.divisions.store');
            Route::put('bidang/{division}', [BoardDivisionController::class, 'update'])->name('board.divisions.update');
            Route::delete('bidang/{division}', [BoardDivisionController::class, 'destroy'])->name('board.divisions.destroy');
            Route::post('bidang/{division}/anggota', [BoardMemberController::class, 'store'])->name('board.members.store');
            Route::get('anggota-pengurus/{member}/ubah', [BoardMemberController::class, 'edit'])->name('board.members.edit');
            Route::put('anggota-pengurus/{member}', [BoardMemberController::class, 'update'])->name('board.members.update');
            Route::delete('anggota-pengurus/{member}', [BoardMemberController::class, 'destroy'])->name('board.members.destroy');

            Route::resource('pengguna', UserController::class)
                ->parameters(['pengguna' => 'user'])->except('show')->names('users');
            Route::post('pengguna/{user}/token', [UserTokenController::class, 'store'])->name('users.tokens.store');
            Route::delete('pengguna/{user}/token/{token}', [UserTokenController::class, 'destroy'])->name('users.tokens.destroy');
        });
    });
});
