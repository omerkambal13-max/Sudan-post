<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignSupportTicketRequest;
use App\Http\Requests\StoreTicketMessageRequest;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\SupportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminSupportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageSupport');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $priority = $request->string('priority')->toString();
        $tickets = SupportTicket::query()
            ->with(['user:id,name,phone', 'assignedTo:id,name', 'shipment:id,tracking_number'])
            ->withCount('messages')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
            }))
            ->when(in_array($status, ['open', 'pending', 'closed'], true), fn ($query) => $query->where('status', $status))
            ->when(in_array($priority, ['low', 'normal', 'high', 'urgent'], true), fn ($query) => $query->where('priority', $priority))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.support.index', compact('tickets', 'search', 'status', 'priority'));
    }

    public function show(SupportTicket $ticket): View
    {
        Gate::authorize('admin.manageSupport');
        $ticket->load([
            'user:id,name,email,phone',
            'shipment:id,tracking_number',
            'assignedTo:id,name',
            'messages.sender:id,name',
        ]);
        $staff = User::query()
            ->where('is_active', true)
            ->where('account_type', 'employee')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.support.show', compact('ticket', 'staff'));
    }

    public function assign(AssignSupportTicketRequest $request, SupportTicket $ticket, SupportService $supportService): RedirectResponse
    {
        Gate::authorize('admin.manageSupport');
        $supportService->assign($ticket, $request->user(), (int) $request->validated('assigned_to'));

        return back()->with('success', 'تم إسناد التذكرة للموظف وحفظ سجل التدقيق.');
    }

    public function reply(StoreTicketMessageRequest $request, SupportTicket $ticket, SupportService $supportService): RedirectResponse
    {
        Gate::authorize('admin.manageSupport');
        if ($ticket->status === 'closed') {
            return back()->withErrors(['message' => 'لا يمكن الرد على تذكرة مغلقة.']);
        }

        $supportService->addStaffReply($ticket, $request->user(), $request->validated('message'));

        return back()->with('success', 'تم إرسال الرد وحفظه بالتذكرة.');
    }

    public function close(Request $request, SupportTicket $ticket, SupportService $supportService): RedirectResponse
    {
        Gate::authorize('admin.manageSupport');
        $supportService->close($ticket, $request->user());

        return back()->with('success', 'تم إغلاق التذكرة مع حفظ السبب التشغيلي وسجل التدقيق.');
    }
}
