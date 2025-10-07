<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//ROTAS INDEX E CREATE
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::get('/create', [UserController::class, 'createUser'])->name('user.create');

//ROTAS DE SENHA
Route::get('/esqueciSenha', [UserController::class, 'esqueciSenha'])->name('user.esqueciSenha');
Route::post('/esqueciSenha', [UserController::class, 'esqueciSenhaStore'])->name('user.esqueciSenhaStore');
Route::get('/redefinirSenha/{id}', [UserController::class, 'redefinirSenha'])->name('user.redefinirSenha');
Route::post('/atualizaSenha/{id}', [UserController::class, 'atualizaSenha'])->name('user.atualizaSenha');


Route::post('/store', [UserController::class, 'store'])->name('user.store');

Route::get('/login', [UserController::class, 'login'])->name('user.login');
Route::post('/loginStore', [UserController:: class, 'loginStore'])->name('login.store');


Route::middleware(['auth'])->group(function () {
    Route::get('/agendamento', [AgendamentoController::class, 'createAgendamento'])->name('agendamento.create');
    Route::post('/agendamento', [AgendamentoController::class, 'agendamentoStore'])->name('agendamento.store');
});