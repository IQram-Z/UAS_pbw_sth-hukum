<?php

use App\Http\Controllers\Admin\ConsultationRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LegalCategoryController;
use App\Http\Controllers\Admin\LegalReferenceController;
use App\Http\Controllers\Admin\LegalServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConsultationPublicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalArticlePublicController;
use App\Http\Controllers\LegalServicePublicController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', HomeController::class)->name('home');

Route::get('/layanan', [LegalServicePublicController::class, 'index'])->name('services.index');
Route::get('/layanan/{legalService:slug}', [LegalServicePublicController::class, 'show'])->name('services.show');

Route::get('/artikel', [LegalArticlePublicController::class, 'index'])->name('articles.index');
Route::get('/artikel/{legalService:slug}', [LegalArticlePublicController::class, 'show'])->name('articles.show');

Route::get('/konsultasi', [ConsultationPublicController::class, 'create'])->name('consultations.create');
Route::post('/konsultasi', [ConsultationPublicController::class, 'store'])->name('consultations.store');

Route::get('/profil', ProfileController::class)->name('profile');

// Autentikasi Internal (tanpa registrasi publik)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Panel Internal / Admin
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('layanan-artikel', LegalServiceController::class)
            ->names('legal-services')
            ->parameters(['layanan-artikel' => 'legalService'])
            ->except(['show']);

        Route::resource('kategori', LegalCategoryController::class)
            ->names('categories')
            ->parameters(['kategori' => 'legalCategory'])
            ->except(['show']);

        Route::resource('referensi', LegalReferenceController::class)
            ->names('references')
            ->parameters(['referensi' => 'legalReference'])
            ->except(['show']);

        Route::resource('konsultasi', ConsultationRequestController::class)
            ->names('consultations')
            ->parameters(['konsultasi' => 'consultationRequest'])
            ->only(['index', 'show', 'update', 'destroy']);

        Route::middleware('can:viewAny,'.User::class)->group(function (): void {
            Route::resource('pengguna', UserController::class)
                ->names('users')
                ->parameters(['pengguna' => 'user'])
                ->except(['show']);
        });
    });
});
