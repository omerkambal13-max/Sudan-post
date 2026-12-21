<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupportTicketRequest;
use App\Http\Requests\StoreTicketMessageRequest;
use App\Models\SupportTicket;
use App\Services\SupportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerSupportController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = SupportTicket::query()
            ->where('user_id', $request->user()->id)
            ->withCount('messages')
            ->latest()
            ->paginate(8);

        return view('customer.support.index', compact('tickets'));
    }

    public function create(): View
    {
        Gate::authorize('create', SupportTicket::class);

        return view('customer.support.create');
    }

    public function store(StoreSupportTicketRequest $request, SupportService $supportService): RedirectResponse
    {
        $ticket = $supportService->createTicket($request->user(), $request->validated());

        return redirect()
            ->route('customer.support.show', $ticket)
            ->with('success', 'تم إنشاء التذكرة وإرسالها لفريق الدعم.');
    }

    public function show(Request $request, SupportTicket $ticket): View
    {
        Gate::authorize('view', $ticket);
        $ticket->load(['messages.sender:id,name', 'shipment:id,tracking_number']);

        return view('customer.support.show', compact('ticket'));
    }

    public function reply(
        StoreTicketMessageRequest $request,
        SupportTicket $ticket,
        SupportService $supportService,
    ): RedirectResponse {
        Gate::authorize('reply', $ticket);
        $supportService->addMessage($ticket, $request->user(), $request->validated('message'));

        return back()->with('success', 'تم إرسال ردك.');
    }
}
