<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');

        return $task && $task->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'              => ['sometimes', 'required', 'string', 'max:200'],
            'type'               => ['sometimes', 'required', 'in:ponctuelle,recurrente,libre'],
            'task_date'          => ['nullable', 'date'],
            'recurrence_days'    => ['nullable', 'array'],
            'recurrence_days.*'  => ['in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Le titre de la tâche est obligatoire.',
            'title.max'            => 'Le titre ne peut pas dépasser 200 caractères.',
            'type.in'              => 'Le type doit être : ponctuelle, récurrente ou libre.',
            'task_date.date'       => 'La date n\'est pas valide.',
            'recurrence_days.*.in' => 'Jour invalide. Valeurs acceptées : lundi à dimanche.',
        ];
    }
}
