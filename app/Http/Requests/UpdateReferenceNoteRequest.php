<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReferenceNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('reference_notes.update', $this->route('reference_note')) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'source' => ['nullable', 'string'],
        ];
    }
}
