<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuiSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'theme' => ['required', 'string', 'in:dark,light'],
            'density' => ['required', 'string', 'in:comfortable,compact'],
            'layout' => ['required', 'string', Rule::in(['topnav', 'sidebar'])],
        ];
    }
}
