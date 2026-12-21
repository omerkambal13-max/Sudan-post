<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use App\Notifications\SupportTicketNotification;

class SupportService
{
    public function createTicket(User $customer, array $data): SupportTicket
    {
        return DB::transaction(function () use ($customer, $data): SupportTicket {
            $ticket = SupportTicket::create([
                'ticket_number' => 'TK-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'user_id' => $customer->id,
                'shipment_id' => $data['shipment_id'] ?? null,
                'subject' => $data['subject'],
                'category' => $data['category'],
                'priority' => $data['priority'] ?? 'normal',
                'status' => 'open',
            ]);

            $this->addMessage($ticket, $customer, $data['message']);
            $this->log($customer, 'support.ticket_created', $ticket);

            return $ticket;
        });
    }

    public function addMessage(SupportTicket $ticket, User $sender, string $message, ?string $attachmentPath = null): TicketMessage
    {
        if ($ticket->status === 'closed') {
            throw new RuntimeException('لا يمكن الرد على تذكرة مغلقة.');
        }

        return $ticket->messages()->create([
            'sender_id' => $sender->id,
            'message' => $message,
            'attachment_path' => $attachmentPath,
        ]);
    }

    public function close(SupportTicket $ticket, User $actor): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $actor): SupportTicket {
            if ($ticket->status === 'closed') {
                throw new RuntimeException('التذكرة مغلقة بالفعل.');
            }

            $oldStatus = $ticket->status;
            $ticket->update(['status' => 'closed', 'closed_at' => now()]);
            ActivityLog::create([
                'user_id' => $actor->id,
                'action' => 'support.ticket_closed',
                'subject_type' => SupportTicket::class,
                'subject_id' => $ticket->id,
                'old_values' => ['status' => $oldStatus, 'closed_at' => null],
                'new_values' => ['status' => 'closed', 'closed_at' => $ticket->closed_at?->toISOString()],
            ]);

            $ticket->user?->notify(new SupportTicketNotification(
                $ticket,
                'تم إغلاق تذكرتك',
                "أغلقت التذكرة {$ticket->ticket_number}.",
            ));

            return $ticket->fresh();
        });
    }

    public function assign(SupportTicket $ticket, User $actor, int $assigneeId): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $actor, $assigneeId): SupportTicket {
            if ($ticket->status === 'closed') {
                throw new RuntimeException('لا يمكن إسناد تذكرة مغلقة.');
            }

            $assignee = User::query()
                ->whereKey($assigneeId)
                ->where('is_active', true)
                ->where('account_type', 'employee')
                ->first();
            if (! $assignee) {
                throw new RuntimeException('الموظف المسؤول غير نشط أو غير صالح للإسناد.');
            }

            $oldAssignee = $ticket->assigned_to;
            $ticket->update(['assigned_to' => $assignee->id, 'status' => 'pending']);
            ActivityLog::create([
                'user_id' => $actor->id,
                'action' => 'support.ticket_assigned',
                'subject_type' => SupportTicket::class,
                'subject_id' => $ticket->id,
                'old_values' => ['assigned_to' => $oldAssignee],
                'new_values' => ['assigned_to' => $assignee->id, 'status' => 'pending'],
            ]);

            return $ticket->fresh(['assignedTo']);
        });
    }

    public function addStaffReply(SupportTicket $ticket, User $actor, string $message): TicketMessage
    {
        if ($ticket->status === 'closed') {
            throw new RuntimeException('لا يمكن الرد على تذكرة مغلقة.');
        }

        return DB::transaction(function () use ($ticket, $actor, $message): TicketMessage {
            $reply = $ticket->messages()->create([
                'sender_id' => $actor->id,
                'message' => $message,
            ]);
            $ticket->update(['status' => 'pending']);
            ActivityLog::create([
                'user_id' => $actor->id,
                'action' => 'support.ticket_reply',
                'subject_type' => SupportTicket::class,
                'subject_id' => $ticket->id,
                'new_values' => ['status' => 'pending'],
            ]);

            $ticket->user?->notify(new SupportTicketNotification(
                $ticket,
                'رد جديد على تذكرتك',
                "وصل رد جديد إلى التذكرة {$ticket->ticket_number}.",
            ));

            return $reply;
        });
    }

    private function log(User $actor, string $action, SupportTicket $ticket): void
    {
        ActivityLog::create([
            'user_id' => $actor->id,
            'action' => $action,
            'subject_type' => SupportTicket::class,
            'subject_id' => $ticket->id,
        ]);
    }
}
