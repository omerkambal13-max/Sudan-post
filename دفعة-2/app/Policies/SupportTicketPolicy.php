<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function view(User $user, SupportTicket $ticket): bool
    {
        if ($user->hasPermission('support.manage')) {
            return true;
        }

        return (int) $ticket->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function reply(User $user, SupportTicket $ticket): bool
    {
        if ($user->hasPermission('support.manage')) {
            return $ticket->status !== 'closed';
        }

        return $this->view($user, $ticket) && $ticket->status !== 'closed';
    }
}
