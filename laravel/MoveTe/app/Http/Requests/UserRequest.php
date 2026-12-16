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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:3|max:50|regex:/^[A-ZÀ-úa-z\s]+$/',
            'email' => 'required|email|unique:users,email,' . $this->user?->id . ',id',
            'role' => 'required|in:user,volunteer,admin',
            "password" => ($this->user?'nullable':'required|confirmed'),
            "photo"=> 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'nullable|string|max:255',

        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome é obrigatório.',
            'name.min' => 'O campo nome deve ter no mínimo :min caracteres.',
            'name.max' => 'O campo nome deve ter no máximo :max caracteres.',
            'name.regex' => 'O campo nome deve conter apenas letras e espaços.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.unique' => 'O email informado já está em uso.',
            'role.required' => 'O campo role é obrigatório.',
            'role.in' => 'O campo role deve ser "N" ou "A".',
            'password.required' => 'O campo password é obrigatório.',
            'password.confirmed' => 'A confirmação da password não corresponde.',
            'photo.image' => 'O arquivo enviado deve ser uma imagem.',
            'photo.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg, gif.',
            'photo.max' => 'A imagem não pode ser maior que 2MB.',
            'address.string' => 'O campo endereço deve ser uma string.',
            'address.max' => 'O campo endereço deve ter no máximo :max caracteres.',
        ];
    }
}
