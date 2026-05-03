<?php

namespace App\Http\Requests;

use App\Models\CustomerPayment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('customers.update') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('paid_at') && $this->paid_at === '') {
            $this->merge(['paid_at' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'amount_idr' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'string', Rule::in([
                CustomerPayment::STATUS_PENDING,
                CustomerPayment::STATUS_PAID,
                CustomerPayment::STATUS_CANCELLED,
                CustomerPayment::STATUS_REFUNDED,
            ])],
            'paid_at' => ['nullable', 'date', 'required_if:status,'.CustomerPayment::STATUS_PAID],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
