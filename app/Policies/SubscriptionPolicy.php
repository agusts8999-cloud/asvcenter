<?php

namespace App\Policies;

use App\Models\Subscription;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class SubscriptionPolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'subscriptions';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, Subscription $subscription): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, Subscription $subscription): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, Subscription $subscription): bool
    {
        return $this->can($user, 'delete');
    }
}
