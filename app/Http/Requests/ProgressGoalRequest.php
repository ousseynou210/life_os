<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgressGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $goal = $this->route('goal');

        return $goal && $goal->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'current' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'current.required' => 'La valeur actuelle est obligatoire.',
            'current.numeric'  => 'La valeur actuelle doit être un nombre.',
            'current.min'      => 'La valeur actuelle ne peut pas être négative.',
        ];
    }
}
