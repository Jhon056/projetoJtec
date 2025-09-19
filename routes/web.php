<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::get('/', [UserController::class, 'index'])->name('user.index');

Route::get('/listarAgendamentos', [UserController::class, 'listarAgendamentos'])->name('user.listarAgendamentos');
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::post('/store', [UserController::class, 'store'])->name('user.store');

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/authenticate', [UserController::class, 'authenticate'])->name('user.authenticate');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::delete('/destroy-user/{agendamento}', [UserController::class, 'destroy'])->name('user.destroy');


// Rotas protegidas por auth nativo
Route::middleware('auth')->group(function () {
    Route::get('/agendamentos/create', [UserController::class, 'createAgendamento'])->name('agendamento.create');
    Route::post('/agendamentos', [UserController::class, 'storeAgendamento'])->name('agendamento.store');

    // Outras rotas protegidas
    Route::get('/show-user/{user}', [UserController::class, 'show'])->name('user.show');
    Route::get('/edit-user/{user}', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/update-user/{user}', [UserController::class, 'update'])->name('user.update');
});