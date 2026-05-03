<?php

namespace App\Models;

use App\Models\Concerns\AssignsBarcodeCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use AssignsBarcodeCode;

    protected $fillable = [
        'code',
        'name',
        'vendor_id',
        'account_id',
        'ip_address',
        'region',
        'operating_system',
        'cpu',
        'ram',
        'storage',
        'metadata',
        'status',
        'notes',
        'webpanel_installation',
        'application_installation',
        'backup_by_vendor',
        'backup',
        'cloudflare_tunnel',
        'credential_link',
        'credential_account',
        'credential_password',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'backup_by_vendor' => 'boolean',
            'cloudflare_tunnel' => 'boolean',
            'credential_password' => 'encrypted',
        ];
    }

    public function hasStoredCredentialPassword(): bool
    {
        return filled($this->attributes['credential_password'] ?? null);
    }

    public function barcodePrefix(): string
    {
        return 'SVC-';
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }
}
