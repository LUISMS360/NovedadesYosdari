<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VarifyRegister extends FormRequest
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
          'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'gmail' => 'required|email|unique:clientes,gmail',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20|unique:clientes,telefono',
            'password' => 'required|string|min:6|confirmed',
        ];
    }
}
