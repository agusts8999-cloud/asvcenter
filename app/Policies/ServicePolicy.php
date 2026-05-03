<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class ServicePolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'services';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Service $service): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Service $service): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Service $service): bool
    {
        return $this->can($user, 'delete');
    }
}
