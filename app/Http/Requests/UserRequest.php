<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $userId = $this->route('user');

        return [
            'nome' => 'required',
            'email' => 'required|email|unique:users,email,' . ($userId ? $userId->id : null),
            'senha' => 'required|min:8',
        ];
    }

    public function messages(): array
    {
        return[
            'nome.required' =>'Campo Nome é obrigatório!',
            'email.required' => 'Campo Email é obrigatório!',
            'email.email' => 'Necessário enviar um Email válido!',
            'email.unique' => 'O e-mail já está cadastrado!',
            'senha.required' => 'Campo com senha é obrigatório!',
            'senha.min' => 'Senha com no minímo :min caracteres!',
        ];
    }
}