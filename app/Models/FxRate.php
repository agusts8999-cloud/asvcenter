<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FxRate extends Model
{
    protected $fillable = [
        'idr_per_usd',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'idr_per_usd' => 'decimal:2',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
