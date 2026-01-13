<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/journals', [PublicController::class, 'journals'])->name('public.journals');
Route::get('/conferences', [PublicController::class, 'conferences'])->name('public.conferences');
Route::get('/events', [PublicController::class, 'events'])->name('public.events');

Route::get('/conferences/{slug}', [PublicController::class, 'showConference'])->name('public.conferences.show');
Route::get('/events/{slug}', [PublicController::class, 'showEvent'])->name('public.events.show');
Route::post('/registrations/store', [PublicController::class, 'storeRegistration'])->name('registrations.store');
