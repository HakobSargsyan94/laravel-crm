<?php

use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('widget');
});

Route::get('/widget', [WidgetController::class, 'show'])->name('widget');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('tickets/{ticketId}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::patch('tickets/{ticket}', [AdminTicketController::class, 'updateStatus'])->name('tickets.update-status');
});
