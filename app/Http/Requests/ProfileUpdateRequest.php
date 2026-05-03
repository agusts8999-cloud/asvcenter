<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxAvatarKb = 2048;

        return [
            'name' => ['nullable', 'string', 'max:255'],
            'avatar' => [
                'nullable',
                'image',
                function (string $attribute, mixed $value, \Closure $fail) use ($maxAvatarKb): void {
                    if (! $value instanceof UploadedFile) {
                        return;
                    }
                    if ($value->getSize() > $maxAvatarKb * 1024) {
                        $fail(trans('validation.max.file', [
                            'attribute' => $attribute,
                            'max' => $maxAvatarKb,
                        ]));
                    }
                },
            ],
        ];
    }
}
