<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'hour' => 'required|date_format:H:i',
            'local' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0',

        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O campo título é obrigatório.',
            'title.max' => 'O campo título deve ter no máximo :max caracteres.',
            'date.required' => 'O campo data é obrigatório.',
            'hour.required' => 'O campo hora é obrigatório.',
            'local.required' => 'O campo local é obrigatório.',
            'local.max' => 'O campo local deve ter no máximo :max caracteres.',
            'distance.required' => 'O campo distância é obrigatório.',
            'distance.min' => 'O campo distância deve ser um valor positivo.',
        ];
    }
}
