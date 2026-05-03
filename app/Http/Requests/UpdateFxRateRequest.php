<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFxRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('fx_rate.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'idr_per_usd' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
