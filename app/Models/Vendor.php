<?php

namespace App\Models;

use App\Models\Concerns\AssignsBarcodeCode;
use App\Support\CatalogOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use AssignsBarcodeCode;

    protected $fillable = [
        'code',
        'name',
        'website',
        'currency',
        'types',
        'registered_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'date',
            'types' => 'array',
        ];
    }

    /** Comma-separated display labels for vendor types (known slugs use translations). */
    public function typesDisplay(): string
    {
        $types = $this->types ?? [];

        return collect($types)
            ->filter(static fn ($t) => is_string($t) && $t !== '')
            ->map(static fn (string $t) => CatalogOptions::typeOptionLabel($t))
            ->implode(', ');
    }

    public function barcodePrefix(): string
    {
        return 'V-';
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
