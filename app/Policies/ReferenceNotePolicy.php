<?php

namespace App\Policies;

use App\Models\ReferenceNote;
use App\Models\User;
use App\Policies\Concerns\ChecksPermission;

class ReferenceNotePolicy
{
    use ChecksPermission;

    protected function prefix(): string
    {
        return 'reference_notes';
    }

    public function viewAny(User $user): bool
    {
        return $this->can($user, 'view');
    }

    public function view(User $user, ReferenceNote $referenceNote): bool
    {
        return $this->can($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'create');
    }

    public function update(User $user, ReferenceNote $referenceNote): bool
    {
        return $this->can($user, 'update');
    }

    public function delete(User $user, ReferenceNote $referenceNote): bool
    {
        return $this->can($user, 'delete');
    }

    public function downloadPdf(User $user, ReferenceNote $referenceNote): bool
    {
        return $this->can($user, 'view');
    }

    public function sendMail(User $user, ReferenceNote $referenceNote): bool
    {
        return $user->can('reference_notes.mail');
    }
}
