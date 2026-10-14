<?php

namespace App\Policies;

use App\Models\Admin;

class AdminPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Admin $model): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Admin $model): bool
    {
        return true;
    }

    public function delete(Admin $admin, Admin $model): bool
    {
        return $admin->isNot($model) && $model->approvedEvents()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
