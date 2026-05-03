<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class WhatsAppSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'api_url' => ['nullable', 'string', 'max:2048'],
            'token' => ['nullable', 'string', 'max:2048'],
            'to_number' => ['nullable', 'string', 'max:64'],
        ];
    }
}
