<?php

namespace App\Http\Requests;

use App\Support\CatalogOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('services.create') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('operating_system') && $this->input('operating_system') === '') {
            $this->merge(['operating_system' => null]);
        }

        $this->merge([
            'cloudflare_tunnel' => $this->boolean('cloudflare_tunnel'),
            'backup_by_vendor' => $this->boolean('backup_by_vendor'),
        ]);

        if ($this->has('credential_password') && $this->input('credential_password') === '') {
            $this->merge(['credential_password' => null]);
        }

        if ($this->has('backup')) {
            $b = $this->input('backup');
            $this->merge(['backup' => is_string($b) ? trim($b) : $b]);
        }
    }

    public function rules(): array
    {
        $allowedOs = app(CatalogOptions::class)->serviceOperatingSystems();
        $osRules = ['nullable', 'string', 'max:255'];
        if ($allowedOs !== []) {
            $osRules[] = Rule::in($allowedOs);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('services', 'code')],
            'vendor_id' => ['required', 'integer', Rule::exists('vendors', 'id')],
            'account_id' => ['required', 'integer', Rule::exists('accounts', 'id')],
            'ip_address' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'operating_system' => $osRules,
            'cpu' => ['nullable', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:255'],
            'storage' => ['nullable', 'string', 'max:255'],
            'metadata' => ['nullable', 'array'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'notes' => ['nullable', 'string'],
            'webpanel_installation' => ['nullable', 'string'],
            'application_installation' => ['nullable', 'string'],
            'backup_by_vendor' => ['boolean'],
            'backup' => [
                Rule::requiredIf(fn () => ! $this->boolean('backup_by_vendor')),
                'string',
                'max:65535',
            ],
            'cloudflare_tunnel' => ['boolean'],
            'credential_link' => ['nullable', 'string', 'max:2048'],
            'credential_account' => ['nullable', 'string', 'max:255'],
            'credential_password' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'backup' => __('forms.fields.backup'),
        ];
    }
}
