<?php

namespace App\Policies;

use App\Models\LegalCategory;
use App\Models\User;

class LegalCategoryPolicy
{
    protected function canManage(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, LegalCategory $legalCategory): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, LegalCategory $legalCategory): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, LegalCategory $legalCategory): bool
    {
        return $this->canManage($user);
    }
}
