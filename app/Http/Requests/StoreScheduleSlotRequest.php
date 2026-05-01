<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:200'],
            'start_time'       => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'description'      => ['nullable', 'string'],
            'domain_id'        => ['required', 'integer', 'exists:domains,id'],
            'day_type'         => ['required', 'in:all,weekday,weekend'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Le titre du créneau est obligatoire.',
            'title.max'                 => 'Le titre ne peut pas dépasser 200 caractères.',
            'start_time.required'       => "L'heure de début est obligatoire.",
            'start_time.date_format'    => "L'heure doit être au format HH:MM.",
            'duration_minutes.required' => 'La durée est obligatoire.',
            'duration_minutes.min'      => 'La durée minimale est de 5 minutes.',
            'duration_minutes.max'      => 'La durée maximale est de 480 minutes (8h).',
            'domain_id.required'        => 'Veuillez sélectionner un domaine.',
            'domain_id.exists'          => 'Ce domaine n\'existe pas.',
            'day_type.required'         => 'Le type de jour est obligatoire.',
            'day_type.in'               => 'Type de jour invalide.',
        ];
    }
}
