<?php

use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\TicketStatisticsController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tickets', TicketController::class)->only(['store']);
Route::apiResource('tickets/statistics', TicketStatisticsController::class)
    ->only(['index'])
    ->names(['index' => 'tickets.statistics']);
