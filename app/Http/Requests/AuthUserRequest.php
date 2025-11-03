<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthUserRequest extends FormRequest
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
            'name'  => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email', 'unique:auth_users,email'],
            'password' => ['required', 'string', 'min:6', 'max:15'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre no es una cadena de texto.',
            'email.unique'   => 'El email ya existe.',
            'email.required'   => 'El email es obligatorio.',
            'password.required' => 'Password es obligatorio.',
            'password.string' => 'Password no es una cadena de texto.',
            'password.max' => 'Password sobrepasa el máximo de dígitos.',
            'password.min' => 'Password no cumple el mínimo de dígitos.'
        ];
    }
}
