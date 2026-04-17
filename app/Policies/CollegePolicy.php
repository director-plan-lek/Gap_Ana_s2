<?php

namespace App\Policies;

use App\Models\College;
use App\Models\User;

class CollegePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function view(User $user, College $college): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function create(User $user): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function update(User $user, College $college): bool
    {
        return $user->role === 'graduate_voc_director';
    }

    public function delete(User $user, College $college): bool
    {
        return false;
    }
}
