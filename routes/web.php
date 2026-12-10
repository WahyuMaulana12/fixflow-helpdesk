<?php

use App\Http\Controllers\TicketPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketPortalController::class, 'index'])->name('home');
Route::post('/tickets', [TicketPortalController::class, 'store'])->name('tickets.store');
Route::get('/track', [TicketPortalController::class, 'search'])->name('tickets.search');
Route::get('/track/{ticketNumber}', [TicketPortalController::class, 'track'])->name('tickets.track');
Route::post('/track/{ticketNumber}/reply', [TicketPortalController::class, 'reply'])->name('tickets.reply');
