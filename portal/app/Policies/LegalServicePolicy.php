<?php

namespace App\Policies;

use App\Models\LegalService;
use App\Models\User;

class LegalServicePolicy
{
    protected function canManage(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, LegalService $legalService): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, LegalService $legalService): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, LegalService $legalService): bool
    {
        return $this->canManage($user);
    }
}
