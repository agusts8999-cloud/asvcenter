<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CurrencySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'default_code' => ['required', 'string', 'size:3', 'regex:/^[A-Za-z]{3}$/'],
            'display_format' => ['nullable', 'string', 'max:255'],
            'thousand_separator' => ['required', 'string', Rule::in(['.', ',', ' '])],
            'decimal_separator' => ['required', 'string', Rule::in(['.', ','])],
            'symbol_position' => ['required', 'string', Rule::in(['prefix', 'suffix'])],
            'symbol_idr' => ['required', 'string', 'max:12'],
            'symbol_usd' => ['required', 'string', 'max:12'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($this->input('thousand_separator') === $this->input('decimal_separator')) {
                $v->errors()->add('decimal_separator', __('settings.currency.sep_must_differ'));
            }
        });
    }
}
