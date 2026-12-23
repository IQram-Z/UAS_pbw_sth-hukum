<?php

namespace App\Policies;

use App\Models\LegalReference;
use App\Models\User;

class LegalReferencePolicy
{
    protected function canManage(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, LegalReference $legalReference): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, LegalReference $legalReference): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, LegalReference $legalReference): bool
    {
        return $this->canManage($user);
    }
}
