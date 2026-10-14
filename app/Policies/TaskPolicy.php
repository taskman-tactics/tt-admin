<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Task;

class TaskPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Task $task): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Task $task): bool
    {
        return true;
    }

    public function delete(Admin $admin, Task $task): bool
    {
        return $task->events()->doesntExist();
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
