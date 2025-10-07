<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'telefone' => 'required|unique:agendamentos',
            'servico' => 'required',
            'data' => 'required|date',
            'hora' => 'required',
            'observacoes' => 'required'
        ];
    }

    public function messages(): array {
        return [
            'telefone.required' => 'O campo telefone é obrigatório',
            'telefone.unique' => 'Telefone já possui um agendamento',
            'servico.required' => 'O campo serviço é obrigatório',
            'data.required' => 'O campo data é obrigatório',
            'hora.required' => 'O campo horário é obrigatório',
            'observacoes.required' => 'O campo observações é obrigatório'
        ];
    }
}


// O request valida os dados antes de chegar ao controller
// retorna automaticamente erros de validação para a view, caso algum dado esteja errado 