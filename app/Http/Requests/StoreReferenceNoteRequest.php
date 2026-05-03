<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReferenceNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('reference_notes.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string'],
            'source' => ['nullable', 'string'],
        ];
    }
}
