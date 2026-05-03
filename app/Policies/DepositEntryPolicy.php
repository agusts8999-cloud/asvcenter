<?php

namespace App\Policies;

use App\Models\DepositEntry;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class DepositEntryPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'deposits';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, DepositEntry $depositEntry): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, DepositEntry $depositEntry): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, DepositEntry $depositEntry): bool
    {
        return $this->can($user, 'delete');
    }
}
