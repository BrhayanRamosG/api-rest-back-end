<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'code'  => ['required', 'string', 'unique:products,code'],
            'price' => ['required', 'numeric', 'min:0', 'max:999'],
            'brand' => ['required', 'string', 'max:100']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre no es una cadena de texto.',
            'code.unique'   => 'El código ya existe.',
            'code.string'   => 'El código no es una cadena  de texto.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio no es numérico.',
            'price.max' => 'El precio sobrepasa el máximo de dígitos.',
            'brand.required' => 'La marca es obligatoria.',
        ];
    }
}
