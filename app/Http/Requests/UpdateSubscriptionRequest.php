<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('subscriptions.update', $this->route('subscription')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('plan_start_date') && $this->filled('plan_term_months')) {
            $start = Carbon::parse($this->plan_start_date)->startOfDay();
            $this->merge([
                'next_due_date' => $start->copy()->addMonths((int) $this->plan_term_months)->toDateString(),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'vendor_id' => ['required', 'integer', Rule::exists('vendors', 'id')],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('subscriptions', 'code')->ignore($this->route('subscription'))],
            'name' => ['required', 'string', 'max:255'],
            'price_usd' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'string', Rule::in(['monthly', 'yearly', 'usage'])],
            'plan_start_date' => ['nullable', 'date'],
            'plan_term_months' => ['nullable', 'integer', 'min:1', 'max:240'],
            'next_due_date' => ['required', 'date'],
            'auto_renew' => ['sometimes', 'boolean'],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
