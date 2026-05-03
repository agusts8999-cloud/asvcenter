<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('sales.update') ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['address', 'phone', 'email'] as $k) {
            if ($this->has($k) && $this->input($k) === '') {
                $this->merge([$k => null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'commission_type' => ['required', 'string', Rule::in([
                Sale::COMMISSION_SUBSCRIPTION,
                Sale::COMMISSION_ONE_TIME,
            ])],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('sales', 'code')->ignore($this->route('sale'))],
        ];
    }
}
