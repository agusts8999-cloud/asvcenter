<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepositEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('deposits.create') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('deposited_at') && $this->deposited_at === '') {
            $this->merge(['deposited_at' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'bank_account_id' => ['required', 'integer', Rule::exists('bank_accounts', 'id')],
            'amount_idr' => ['required', 'numeric', 'min:0.01'],
            'deposited_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
