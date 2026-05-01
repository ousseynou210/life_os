<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $domain = $this->route('domain');

        return $domain && $domain->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'  => ['required', 'string', 'max:200'],
            'target' => ['required', 'numeric', 'min:0.01'],
            'unit'   => ['required', 'string', 'max:50'],
            'month'  => ['nullable', 'string', 'regex:/^\d{4}-\d{2}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'  => "Le titre de l'objectif est obligatoire.",
            'title.max'       => 'Le titre ne peut pas dépasser 200 caractères.',
            'target.required' => 'La valeur cible est obligatoire.',
            'target.numeric'  => 'La valeur cible doit être un nombre.',
            'target.min'      => 'La valeur cible doit être supérieure à 0.',
            'unit.required'   => "L'unité est obligatoire.",
            'unit.max'        => "L'unité ne peut pas dépasser 50 caractères.",
            'month.regex'     => 'Le mois doit être au format YYYY-MM.',
        ];
    }
}
