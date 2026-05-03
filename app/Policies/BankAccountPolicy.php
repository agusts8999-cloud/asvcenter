<?php

namespace App\Policies;

use App\Models\BankAccount;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class BankAccountPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'bank_accounts';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, BankAccount $bankAccount): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, BankAccount $bankAccount): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, BankAccount $bankAccount): bool
    {
        return $this->can($user, 'delete');
    }
}
