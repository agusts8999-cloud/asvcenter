<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class TransactionPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'transactions';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Transaction $transaction): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Transaction $transaction): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Transaction $transaction): bool
    {
        return $this->can($user, 'delete');
    }
}
