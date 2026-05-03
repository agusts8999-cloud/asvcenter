<?php

namespace App\Models\Concerns;

trait AssignsBarcodeCode
{
    protected static function bootAssignsBarcodeCode(): void
    {
        static::created(static function ($model) {
            if (! method_exists($model, 'barcodePrefix')) {
                return;
            }
            $prefix = $model->barcodePrefix();
            if ($prefix === '' || ! empty($model->code)) {
                return;
            }
            $model->updateQuietly([
                'code' => $prefix.str_pad((string) $model->id, 6, '0', STR_PAD_LEFT),
            ]);
        });
    }
}
