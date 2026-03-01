<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/events', [EventController::class, 'index'])->name('evenements');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('evenement_detail');
Route::get('/evenements_passe/{event:slug}', [EventController::class, 'show'])->name('evenement_detail_past');
Route::get('/evenements_passe', [EventController::class, 'archive'])->name('evenements_past');
Route::get('/inscription_decline', [GuestController::class, 'declineInvitation'])->name('inscription_decline');

Route::view('/inscription_validee', 'inscription_validee')->name('inscription_validee');

Route::post('/guest/store', [GuestController::class, 'store'])->name('guest.store');
Route::post('/evenement/{event}/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');


// Route::get('/test', function () {
//     $event = App\Models\Event::find(1);
//     dd($event->user);
//     dd(App\Models\Event::find(1)->with('user')->first());
// });
