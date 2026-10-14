<?php

namespace App\Policies;

use App\Enums\EventStatus;
use App\Models\Admin;
use App\Models\Event;

class EventPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Event $event): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Event $event): bool
    {
        return $event->status === EventStatus::Pending;
    }

    public function delete(Admin $admin, Event $event): bool
    {
        return in_array($event->status, [EventStatus::Pending, EventStatus::Cancelled], true);
    }

    public function deleteAny(Admin $admin): bool
    {
        return true;
    }
}
