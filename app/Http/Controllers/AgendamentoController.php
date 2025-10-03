<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoRequest;
use App\Models\Agendamento;
use Illuminate\Http\Request;

class AgendamentoController extends Controller
{
    // Mostra o formulário de agendamento
    public function createAgendamento(){
        return view('agendamento');
    }

    // Salva o agendamento no banco
    public function agendamentoStore(AgendamentoRequest $request){
       /** @var \App\Models\User $user */
       $user = auth()->user();
        Agendamento::create([
            'user_id' => $user->id,          // pega o usuário logado
            'telefone' => $request->telefone,
            'servico' => $request->servico,
            'data' => $request->data,
            'hora' => $request->hora,
            'observacoes' => $request->observacoes
        ]);

        return redirect()->route('user.index')->with('success', 'Agendamento cadastrado com sucesso!');
    }
}
