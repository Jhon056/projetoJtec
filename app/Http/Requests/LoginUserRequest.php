<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cpf' => 'required|exists:users,cpf',             
            'password' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.exists' => 'Insira um CPF válido.',
            'password.required' => 'A senha é obrigatória.'
        ];
    }
}
