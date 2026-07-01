<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// =========================
// HALAMAN PUBLIK / USER
// =========================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/campaigns', [PublicController::class, 'campaigns'])->name('campaigns');
Route::get('/campaigns/{campaign}', [PublicController::class, 'show'])->name('campaigns.show');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', function () {
    return redirect()->route('contact')->with('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi AdVanta!');
})->name('contact.submit');

// =========================
// AUTH / LOGIN ADMIN
// =========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================
// HALAMAN ADMIN - WAJIB LOGIN
// =========================
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.login')
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.campaigns.index');
        })->name('dashboard');

        Route::get('/campaigns/export-pdf', [CampaignController::class, 'exportPdf'])
            ->name('campaigns.exportPdf');

        Route::resource('campaigns', CampaignController::class)->except(['show']);
    });
