<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Player;

class PlayerPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Player $player): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Player $player): bool
    {
        return true;
    }

    public function delete(Admin $admin, Player $player): bool
    {
        return $player->events()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
