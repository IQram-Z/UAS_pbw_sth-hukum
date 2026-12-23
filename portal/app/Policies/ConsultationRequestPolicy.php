<?php

namespace App\Policies;

use App\Models\ConsultationRequest;
use App\Models\User;

class ConsultationRequestPolicy
{
    protected function canManage(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, ConsultationRequest $consultationRequest): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, ConsultationRequest $consultationRequest): bool
    {
        return $this->canManage($user);
    }

    public function delete(User $user, ConsultationRequest $consultationRequest): bool
    {
        return $this->canManage($user);
    }
}
