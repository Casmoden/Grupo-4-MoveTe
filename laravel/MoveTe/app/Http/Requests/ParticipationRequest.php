<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParticipationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'event_id' => 'required|exists:events,id',
            'date' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'O campo utilizador é obrigatório.',
            'user_id.exists' => 'O utilizador selecionado não existe.',
            'event_id.required' => 'O campo evento é obrigatório.',
            'event_id.exists' => 'O evento selecionado não existe.',
            'date.required' => 'O campo data é obrigatório.',
            'date.date' => 'O campo data deve ser uma data válida.',
        ];
    }
}
