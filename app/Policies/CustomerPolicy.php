<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class CustomerPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'customers';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $this->can($user, 'delete');
    }
}
