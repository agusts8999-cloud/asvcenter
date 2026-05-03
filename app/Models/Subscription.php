<?php

namespace App\Models;

use App\Models\Concerns\AssignsBarcodeCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use AssignsBarcodeCode;

    protected $fillable = [
        'code',
        'service_id',
        'vendor_id',
        'name',
        'price_usd',
        'billing_cycle',
        'next_due_date',
        'auto_renew',
        'metadata',
        'reminder_due_7',
        'reminder_due_3',
        'reminder_due_1',
    ];

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'next_due_date' => 'date',
            'auto_renew' => 'boolean',
            'metadata' => 'array',
            'reminder_due_7' => 'boolean',
            'reminder_due_3' => 'boolean',
            'reminder_due_1' => 'boolean',
        ];
    }

    public function barcodePrefix(): string
    {
        return 'SUB-';
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
