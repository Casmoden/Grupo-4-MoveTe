<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\ParticipationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\VolunteerController;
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

Route::get('/termsConditions', [PageController::class, 'termsConditions'])->name('termsConditions');

Route::get('/news', [PageController::class, 'news'])->name('news');

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');

Route::get('/sponsor', [SponsorController::class, 'index'])->name('sponsor.index');

Route::post('/partner', [PartnerController::class, 'store']) ->middleware('auth') ->name('partners.store');

Route::post('/sponsor', [SponsorController::class, 'store'])->middleware('auth')->name('sponsor.store');

Route::get('/partner', [SponsorController::class, 'index']);

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::post('/participations', [ParticipationController::class, 'store'])
    ->middleware('auth')
    ->name('participations.store');

Route::get('/challenge', [ChallengeController::class, 'index'])->name('challenge.index');

Route::get('/voluntariado', [PageController::class, 'volunteer'])->name('volunteer');
Route::post('/voluntariado', [VolunteerController::class, 'store'])->name('volunteer.store');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
