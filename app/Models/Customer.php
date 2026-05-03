<?php

namespace App\Models;

use App\Models\Concerns\AssignsBarcodeCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use AssignsBarcodeCode;

    protected $fillable = [
        'code',
        'name',
        'phone',
        'website',
        'email',
        'address',
        'service_id',
        'sales_id',
        'registered_at',
        'subscription_started_at',
        'subscription_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'date',
            'subscription_started_at' => 'date',
            'subscription_ends_at' => 'date',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'sales_id');
    }

    public function barcodePrefix(): string
    {
        return 'C-';
    }

    public function payments(): HasMany
    {
        return $this->hasMany(CustomerPayment::class);
    }
}
