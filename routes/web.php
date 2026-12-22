<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'index']);
Route::resource('tickets', TicketController::class)->except(['edit', 'destroy']);