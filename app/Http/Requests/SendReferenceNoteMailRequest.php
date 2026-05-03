<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendReferenceNoteMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('sendMail', $this->route('reference_note')) ?? false;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
