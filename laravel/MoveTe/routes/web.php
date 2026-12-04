<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SponsorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('index');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');

Route::get('/aboutUs', [PageController::class, 'aboutUs'])->name('aboutUs');

Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

Route::get('/accessibilityPolicy', [PageController::class, 'accessibilityPolicy'])->name('accessibilityPolicy');

Route::get('/healthAdvice', [PageController::class, 'healthAdvice'])->name('healthAdvice');

Route::get('/regulationsSafety', [PageController::class, 'regulationsSafety'])->name('regulationsSafety');

Route::get('/walkerCode', [PageController::class, 'walkerCode'])->name('walkerCode');

Route::get('/cookies', [PageController::class, 'cookies'])->name('cookies');

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');

Route::get('/sponsor', [SponsorController::class, 'index'])->name('sponsor.index');

Route::post('/partner', [PartnerController::class, 'store']) ->middleware('auth') ->name('partners.store');

Route::post('/sponsor', [SponsorController::class, 'store'])->middleware('auth')->name('sponsor.store');

Route::get('/partner', [SponsorController::class, 'index']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
