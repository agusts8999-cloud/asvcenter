<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('customers.update') ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['registered_at', 'subscription_started_at', 'subscription_ends_at', 'sales_id'] as $k) {
            if ($this->has($k) && $this->input($k) === '') {
                $this->merge([$k => null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'website' => ['nullable', 'string', 'max:2048'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:5000'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'sales_id' => ['nullable', 'integer', Rule::exists('sales', 'id')],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('customers', 'code')->ignore($this->route('customer'))],
            'registered_at' => ['nullable', 'date'],
            'subscription_started_at' => ['nullable', 'date'],
            'subscription_ends_at' => ['nullable', 'date', 'after_or_equal:subscription_started_at'],
        ];
    }
}
