<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');

Route::put('/tickets/{ticket}', [TicketController::class, 'update'])
    ->name('tickets.update');