<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendamentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'servico' => 'required|string',
            'data' => 'required|date|after_or_equal:today', //after_or_equal:today garantir que a data seja maior ou igual a de hoje
            'observacoes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'servico.required' => 'Selecione o tipo de serviço.',
            'data.required' => 'Informe a data do agendamento.',
            'data.date' => 'Data inválida.',
            'data.after_or_equal' => 'A data não pode ser no passado.',
        ];
    }
}
