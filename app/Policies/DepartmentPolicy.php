<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function view(User $user, Department $department): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function create(User $user): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function update(User $user, Department $department): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function delete(User $user, Department $department): bool
    {
        return $user->role === 'graduate_voc_director';
    }
}
