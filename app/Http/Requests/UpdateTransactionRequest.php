<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PreparesTransactionPayload;
use App\Models\Subscription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    use PreparesTransactionPayload;

    public function authorize(): bool
    {
        return $this->user()?->can('transactions.update', $this->route('transaction')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('bank_account_id')) {
            $this->merge(['bank_account_id' => null]);
        }

        if ($this->filled('subscription_id')) {
            $sub = Subscription::query()->with('vendor')->find($this->subscription_id);
            if ($sub) {
                $this->merge([
                    'vendor_id' => $sub->vendor_id,
                    '_vendor_currency' => $sub->vendor?->currency ?? 'USD',
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'vendor_id' => ['required', 'integer', Rule::exists('vendors', 'id')],
            'subscription_id' => ['required', 'integer', Rule::exists('subscriptions', 'id')],
            'bank_account_id' => ['nullable', 'integer', Rule::exists('bank_accounts', 'id')],
            '_vendor_currency' => ['required', 'string', Rule::in(['USD', 'IDR'])],
            'amount_usd' => [Rule::requiredIf(fn () => $this->input('_vendor_currency') === 'USD'), 'nullable', 'numeric', 'min:0'],
            'amount_idr_entry' => [Rule::requiredIf(fn () => $this->input('_vendor_currency') === 'IDR'), 'nullable', 'numeric', 'min:0.01'],
            'exchange_rate' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:64'],
            'paid_at' => ['nullable', 'date'],
        ];
    }
}
