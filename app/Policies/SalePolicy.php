<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class SalePolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'sales';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Sale $sale): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Sale $sale): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $this->can($user, 'delete');
    }
}
