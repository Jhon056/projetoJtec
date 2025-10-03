<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'cpf' => 'required|unique:users',
            'telefone' => 'required|unique:users',
            'password' => 'required|min:8|confirmed'
        ];
    }

    public function messages(): array {
        return [
            'name.required' => 'O campo nome é obrigatório!',
            'email.required' => 'O campo e-mail é obrigatório!',
            'email.email' => 'Informe um endereço de e-mail válido!',
            'email.unique' => 'O e-mail inserido já está cadastrado!',
            'cpf.required' => 'O campo CPF é obrigatório!',
            'cpf.unique' => 'O CPF inserido já está cadastrado!',
            'password.required' => 'A senha é obrigatória!',
            'password.min' => 'A senha deve conter no mínimo :min caracteres!',
            'password.confirmed' => 'As senhas não coincidem!'
        ];
    }
}
