<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class ChallengeRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'todo' => 'required|string|max:255',
            'category' => 'required|in:Corrida,Caminhada,Mobilidade',
            'difficulty' => 'required|in:Fácil,Médio,Difícil',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:50',

        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome é obrigatório.',
            'name.max' => 'O campo nome deve ter no máximo :max caracteres.',
            'todo.required' => 'O campo o que fazer é obrigatório.',
            'todo.max' => 'O campo o que fazer deve ter no máximo :max caracteres.',
            'category.required' => 'O campo categoria é obrigatório.',
            'category.in' => 'Selecione uma categoria válida.',
            'difficulty.required' => 'O campo dificuldade é obrigatório.',
            'difficulty.in' => 'Selecione uma dificuldade válida.',
            'duration.max' => 'O campo duração deve ter no máximo :max caracteres.',
        ];
    }
}
