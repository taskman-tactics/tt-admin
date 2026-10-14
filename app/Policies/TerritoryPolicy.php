<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Territory;

class TerritoryPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Territory $territory): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Territory $territory): bool
    {
        return true;
    }

    public function delete(Admin $admin, Territory $territory): bool
    {
        return $territory->activities()->doesntExist()
            && $territory->events()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
