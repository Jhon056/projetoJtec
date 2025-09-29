<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/create', [UserController::class, 'createUser'])->name('user.create');
Route::get('/esqueciSenha', [UserController::class, 'esqueciSenha'])->name('user.esqueciSenha');
Route::post('/store', [UserController::class, 'store'])->name('user.store');
Route::get('/agendamento', [AgendamentoController::class, 'createAgendamento'])->name('agendamento.create');
Route::post('/agendamentoStore', [AgendamentoController::class, 'agendamentoStore'])->name('agendamento.store');
Route::get('/login', [UserController::class, 'login'])->name('user.login');
Route::post('/loginStore', [UserController:: class, 'loginStore'])->name('login.store');