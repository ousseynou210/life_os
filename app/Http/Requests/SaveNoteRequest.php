<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $domain = $this->route('domain');

        return $domain && $domain->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'content' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.string' => 'Le contenu doit être du texte.',
        ];
    }
}
