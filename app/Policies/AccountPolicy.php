<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class AccountPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'accounts';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Account $account): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Account $account): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Account $account): bool
    {
        return $this->can($user, 'delete');
    }
}
