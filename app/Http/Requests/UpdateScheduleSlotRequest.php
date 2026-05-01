<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slot = $this->route('scheduleSlot');

        return $slot && $slot->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'            => ['sometimes', 'required', 'string', 'max:200'],
            'start_time'       => ['sometimes', 'required', 'date_format:H:i'],
            'duration_minutes' => ['sometimes', 'required', 'integer', 'min:5', 'max:480'],
            'description'      => ['nullable', 'string'],
            'domain_id'        => ['sometimes', 'required', 'integer', 'exists:domains,id'],
            'day_type'         => ['sometimes', 'required', 'in:all,weekday,weekend'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Le titre du créneau est obligatoire.',
            'title.max'                 => 'Le titre ne peut pas dépasser 200 caractères.',
            'start_time.date_format'    => "L'heure doit être au format HH:MM.",
            'duration_minutes.min'      => 'La durée minimale est de 5 minutes.',
            'duration_minutes.max'      => 'La durée maximale est de 480 minutes (8h).',
            'domain_id.exists'          => 'Ce domaine n\'existe pas.',
            'day_type.in'               => 'Type de jour invalide.',
        ];
    }
}
