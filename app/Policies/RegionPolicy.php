<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Region;

class RegionPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Region $region): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Region $region): bool
    {
        return true;
    }

    public function delete(Admin $admin, Region $region): bool
    {
        return $region->territories()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
