<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class LocaleSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'default_locale' => ['required', 'string', 'in:'.implode(',', config('app.available_locales', ['id', 'en']))],
        ];
    }
}
