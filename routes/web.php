<?php
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MessageController::class, 'home'])->name('home');

Route::get('/guestbook', [MessageController::class, 'index'])->name('guestbook.index');
Route::post('/guestbook', [MessageController::class, 'store'])->name('messages.store');
Route::delete('/guestbook/{id}', [MessageController::class, 'destroy'])->name('guestbook.destroy');
Route::get('/guestbook/{id}/edit', [MessageController::class, 'edit'])->name('guestbook.edit');
Route::put('/guestbook/{id}', [MessageController::class, 'update'])->name('guestbook.update');