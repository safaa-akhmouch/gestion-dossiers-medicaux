<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class DossierPolicy
{
    public function view(User $user, Consultation $dossier): bool
    {
        return $user->role === User::ROLE_ADMIN || $this->isAssignedMedecin($user, $dossier);
    }

    public function update(User $user, Consultation $dossier): bool
    {
        return $user->role === User::ROLE_ADMIN || $this->isAssignedMedecin($user, $dossier);
    }

    protected function isAssignedMedecin(User $user, Consultation $dossier): bool
    {
        if ($user->role !== User::ROLE_MEDECIN) {
            return false;
        }

        return (int) optional($dossier->medecin)->user_id === (int) $user->id;
    }
}
