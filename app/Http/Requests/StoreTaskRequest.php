<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $goal = $this->route('goal');

        return $goal && $goal->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'              => ['required', 'string', 'max:200'],
            'type'               => ['required', 'in:ponctuelle,recurrente,libre'],
            'task_date'          => ['nullable', 'required_if:type,ponctuelle', 'date'],
            'recurrence_days'    => ['nullable', 'required_if:type,recurrente', 'array', 'min:1'],
            'recurrence_days.*'  => ['in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'              => 'Le titre de la tâche est obligatoire.',
            'title.max'                   => 'Le titre ne peut pas dépasser 200 caractères.',
            'type.required'               => 'Le type de tâche est obligatoire.',
            'type.in'                     => 'Le type doit être : ponctuelle, récurrente ou libre.',
            'task_date.required_if'       => 'La date est obligatoire pour une tâche ponctuelle.',
            'task_date.date'              => 'La date n\'est pas valide.',
            'recurrence_days.required_if' => 'Sélectionnez au moins un jour pour une tâche récurrente.',
            'recurrence_days.min'         => 'Sélectionnez au moins un jour de récurrence.',
            'recurrence_days.*.in'        => 'Jour invalide. Valeurs acceptées : lundi à dimanche.',
        ];
    }
}
