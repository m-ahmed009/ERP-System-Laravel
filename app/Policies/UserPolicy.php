<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{

    use HandlesAuthorization;

    public function update(User $user, User $model)
    {
        //Only admin and manager can update users
        return in_array($user->role, ['admin', 'manager']);
    }

    public function delete(User $user, User $model)
    {
        // Only admin can delete users
        return $user->role === 'admin';
    }
}
