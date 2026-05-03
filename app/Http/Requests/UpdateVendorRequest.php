<?php

namespace App\Http\Requests;

use App\Support\CatalogOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('vendors.update', $this->route('vendor')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('registered_at') && $this->registered_at === '') {
            $this->merge(['registered_at' => null]);
        }

        if (! $this->has('types') || ! is_array($this->input('types'))) {
            $this->merge(['types' => []]);
        } else {
            $clean = [];
            foreach ($this->input('types') as $t) {
                if (is_string($t)) {
                    $s = trim($t);
                    if ($s !== '') {
                        $clean[] = $s;
                    }
                }
            }
            $this->merge(['types' => array_values(array_unique($clean))]);
        }
    }

    public function rules(): array
    {
        $catalog = app(CatalogOptions::class)->vendorTypes();

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('vendors', 'code')->ignore($this->route('vendor'))],
            'website' => ['nullable', 'string', 'max:2048'],
            'currency' => ['required', 'string', Rule::in(['USD', 'IDR'])],
            'types' => ['required', 'array', 'min:1'],
            'types.*' => ['required', 'string', 'max:64', Rule::in($catalog)],
            'registered_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
