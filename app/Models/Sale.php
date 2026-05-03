<?php

namespace App\Models;

use App\Models\Concerns\AssignsBarcodeCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use AssignsBarcodeCode;

    public const COMMISSION_SUBSCRIPTION = 'subscription';

    public const COMMISSION_ONE_TIME = 'one_time';

    protected $table = 'sales';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'commission_type',
        'code',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function barcodePrefix(): string
    {
        return 'SAL-';
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'sales_id');
    }
}
