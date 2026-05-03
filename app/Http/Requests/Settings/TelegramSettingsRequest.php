<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class TelegramSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'bot_token' => ['nullable', 'string', 'max:2048'],
            'chat_id' => ['nullable', 'string', 'max:128'],
        ];
    }
}
