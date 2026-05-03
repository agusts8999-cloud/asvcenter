<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;
use App\Policies\Concerns\ChecksPermission;

class VendorPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'vendors';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Vendor $vendor): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Vendor $vendor): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Vendor $vendor): bool
    {
        return $this->can($user, 'delete');
    }
}
