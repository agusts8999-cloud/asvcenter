<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait ChecksPermission
{
    abstract protected function prefix(): string;

    protected function can(User $user, string $action): bool
    {
        return $user->can($this->prefix().'.'.$action);
    }
}
