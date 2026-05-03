<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class SystemSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'app_debug' => $this->boolean('app_debug'),
            'remove_logo' => $this->boolean('remove_logo'),
        ]);
    }

    public function rules(): array
    {
        $maxLogoKb = 2048;

        return [
            'app_name' => ['required', 'string', 'max:255'],
            'app_timezone' => ['required', 'string', 'max:64'],
            'app_debug' => ['required', 'boolean'],
            'contact_phone' => ['nullable', 'string', 'max:64'],
            'contact_email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'credits' => ['nullable', 'string', 'max:60000'],
            'remove_logo' => ['sometimes', 'boolean'],
            'logo' => [
                'nullable',
                'image',
                function (string $attribute, mixed $value, \Closure $fail) use ($maxLogoKb): void {
                    if (! $value instanceof UploadedFile) {
                        return;
                    }
                    if ($value->getSize() > $maxLogoKb * 1024) {
                        $fail(trans('validation.max.file', [
                            'attribute' => $attribute,
                            'max' => $maxLogoKb,
                        ]));
                    }
                },
            ],
        ];
    }
}
