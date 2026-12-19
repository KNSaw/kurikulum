<?php

namespace App\Models\Concerns;

trait HasApiRoles
{
    public function hasRole(string $role): bool
    {
        return $this->tokenCan('role:' . $role);
    }

    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }
}
