<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Team;

class TeamPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Team $team): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Team $team): bool
    {
        return true;
    }

    public function delete(Admin $admin, Team $team): bool
    {
        return $team->players()->doesntExist()
            && $team->actedEvents()->doesntExist()
            && $team->targetedEvents()->doesntExist()
            && $team->heldTerritories()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
