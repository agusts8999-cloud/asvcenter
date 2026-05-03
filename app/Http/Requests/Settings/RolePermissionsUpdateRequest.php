<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class RolePermissionsUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.manage') ?? false;
    }

    public function rules(): array
    {
        $guard = 'web';
        $names = Permission::query()->where('guard_name', $guard)->pluck('name')->all();

        return [
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($names)],
        ];
    }
}
