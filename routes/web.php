<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuggestionController;
use Illuminate\Support\Facades\Route;

// Landing
Route::get('/', function () {
    return view('welcome');
});

// Guest pages
Route::get('/start', function () {
    return view('user.start');
});

// MAIN AUTH ROUTES
Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/complaints', [ComplaintController::class, 'index'])->name('complaint.index');
    Route::post('/chat/send', [ChatController::class, 'complaintSend'])->name('chat.send');
    Route::get('/admin/complaint/latest-chats/{complaint}', [ComplaintController::class, 'latestChats']);
    Route::patch('/complaint/{id}/proses', [ComplaintController::class, 'proses'])->name('complaint.proses');
    Route::patch('/complaint/{id}/selesai', [ComplaintController::class, 'selesai'])->name('complaint.selesai');

});
;




// PUBLIC ROUTES (complaint & suggestion)
Route::get('/complaint', [ComplaintController::class, 'create'])->name('complaint.create');
Route::post('/complaint', [ComplaintController::class, 'store'])->name('complaint.store');
Route::get('/complaint/{id}', [ComplaintController::class, 'show'])->name('complaint.show');
Route::post('/complaint/{id}/reply', [ComplaintController::class, 'reply'])->name('complaint.reply');
Route::get('/search', [ComplaintController::class, 'search'])->name('complaint.search');
Route::get('/complainttrack/{kode}', [ComplaintController::class, 'track'])->name('complaint.track');

Route::get('/saran', [SuggestionController::class, 'create'])->name('saran.create');
Route::post('/saran', [SuggestionController::class, 'store'])->name('saran.store');
Route::get('/saran/{id}', [SuggestionController::class, 'show'])->name('saran.show');
Route::get('/sarantrack/{kode}', [SuggestionController::class, 'track'])->name('suggestion.track');

// auth.php dari Breeze/Fortify
require __DIR__.'/auth.php';
