<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewOwnProfile(User $user, User $target): bool
    {
        return $user->is($target);
    }

    public function updateOwnProfile(User $user, User $target): bool
    {
        return $user->is($target);
    }

    public function viewAny(User $user): bool
    {
        return $this->canManageUsers($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageUsers($user);
    }

    public function view(User $user, User $target): bool
    {
        return $this->canManageUsers($user)
            && ($this->isAdmin($user) || $target->level !== 'Admin');
    }

    public function update(User $user, User $target): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        return in_array($user->level, config('permissions.abilities.users.manageOperational', []), true)
            && $target->id !== $user->id
            && in_array($target->level, array_merge(config('permissions.abilities.users.assignableOperational', []), ['Aslab']), true);
    }

    public function delete(User $user, User $target): bool
    {
        if ($target->id === $user->id) {
            return false;
        }

        return $this->isAdmin($user)
            || (in_array($user->level, config('permissions.abilities.users.manageOperational', []), true)
                && in_array($target->level, array_merge(config('permissions.abilities.users.assignableOperational', []), ['Aslab']), true));
    }

    public function assignRole(User $user, string $level): bool
    {
        if ($this->isAdmin($user)) {
            return in_array($level, config('permissions.levels', []), true);
        }

        return in_array($user->level, config('permissions.abilities.users.manageOperational', []), true)
            && in_array($level, config('permissions.levels', []), true)
            && in_array($level, config('permissions.abilities.users.assignableOperational', []), true);
    }

    public function changeOwnAuthorization(User $user, User $target): bool
    {
        return $this->isAdmin($user) || $target->id !== $user->id;
    }

    private function canManageUsers(User $user): bool
    {
        return $this->isAdmin($user)
            || in_array($user->level, config('permissions.abilities.users.manageOperational', []), true);
    }

    private function isAdmin(User $user): bool
    {
        return in_array($user->level, config('permissions.abilities.users.manageAll', []), true);
    }
}
