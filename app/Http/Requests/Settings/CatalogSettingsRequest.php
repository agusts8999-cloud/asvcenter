<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class CatalogSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'vendor_types' => ['nullable', 'string', 'max:65535'],
            'service_operating_systems' => ['nullable', 'string', 'max:65535'],
        ];
    }
}
