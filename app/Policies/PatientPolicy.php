<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // semua boleh list
    }

    public function view(User $user, Patient $patient): bool
    {
        if ($user->isAdmin()) return true;
        return $patient->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true; // semua boleh create
    }

    public function update(User $user, Patient $patient): bool
    {
        if ($user->isAdmin()) return true;
        return $patient->created_by === $user->id;
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $user->isAdmin(); // only admin boleh delete
    }

    public function restore(User $user, Patient $patient): bool
    {
        return $user->isAdmin(); // only admin boleh restore
    }
}