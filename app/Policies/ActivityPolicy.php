<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\Admin;

class ActivityPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Activity $activity): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Activity $activity): bool
    {
        return true;
    }

    public function delete(Admin $admin, Activity $activity): bool
    {
        return $activity->tasks()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
