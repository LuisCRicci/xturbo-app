<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('read users')
            ? Response::allow()
            : Response::deny('You do not have permission to view users.');
    }

    public function view(User $user, User $model)
    {
        return $user->hasPermissionTo('read users')
            ? Response::allow()
            : Response::deny('You do not have permission to view this user.');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('create users')
            ? Response::allow()
            : Response::deny('You do not have permission to create users.');
    }

    public function update(User $user, User $model)
    {
        return $user->hasPermissionTo('update users')
            ? Response::allow()
            : Response::deny('You do not have permission to update this user.');
    }

    public function delete(User $user, User $model)
    {
        return $user->hasPermissionTo('delete users')
            ? Response::allow()
            : Response::deny('You do not have permission to delete this user.');
    }
}

