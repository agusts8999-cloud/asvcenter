<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepositEntry extends Model
{
    protected $fillable = [
        'bank_account_id',
        'amount_idr',
        'idr_per_usd',
        'amount_usd',
        'deposited_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount_idr' => 'decimal:2',
            'idr_per_usd' => 'decimal:2',
            'amount_usd' => 'decimal:2',
            'deposited_at' => 'datetime',
        ];
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }
}
