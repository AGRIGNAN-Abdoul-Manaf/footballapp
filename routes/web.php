<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BallController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\MainController;
use App\Http\Middleware\GuestMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, "home"] )->name ('home');
Route::middleware([GuestMiddleware::class])->group(function () {
    
    Route::get('/login', [MainController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});
Route::get('/base1', [MainController::class, 'base1'])->name('base1');
Route::get('/details1', [MainController::class, 'details1'])->name('details1');
Route::get('/details2', [MainController::class, 'details2'])->name('details2');
Route::get('/base2', [MainController::class, "base2"] )->name ('base2');

Route::get('/balls', [BallController::class, 'index'])->name('balls.index');
Route::get('/balls/create', [BallController::class, 'create'])->name('balls.create');
Route::post('/balls/store', [BallController::class, 'store'])->name('balls.store');
Route::get('/balls/{id}/show', [BallController::class, 'show'])->name('balls.show');
Route::get('/balls/{id}/edit', [BallController::class, 'edit'])->name('balls.edit');
Route::put('/balls/{id}/update', [BallController::class, 'update'])->name('balls.update');
Route::delete('/balls/{id}/destroy', [BallController::class, 'destroy'])->name('balls.destroy');

Route::get('/equipes', [EquipeController::class, 'index'])->name('equipes.index');
Route::get('/equipes/create', [EquipeController::class, 'create'])->name('equipes.create');
Route::post('/equipes/store', [EquipeController::class, 'store'])->name('equipes.store');
Route::get('/equipes/{id}/show', [EquipeController::class, 'show'])->name('equipes.show');
Route::get('/equipes/{id}/edit', [EquipeController::class, 'edit'])->name('equipes.edit');
Route::put('/equipes/{id}/update', [EquipeController::class, 'update'])->name('equipes.update');
Route::delete('/equipes/{id}/destroy', [EquipeController::class, 'destroy'])->name('equipes.destroy');