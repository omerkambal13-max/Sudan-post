@extends('layouts.customer')

@section('title', 'تفاصيل التذكرة | البريد الوطني السوداني')

@section('content')
<div class="mx-auto max-w-3xl">
    <a href="{{ route('customer.support.index') }}" class="text-sm font-bold text-sky-700">← العودة للدعم</a>
    <div class="mt-5 flex flex-col justify-between gap-4 rounded-2xl bg-[#071b3a] p-6 text-white sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-sky-200">{{ $ticket->ticket_number }}</p><h1 class="mt-2 text-xl font-extrabold">{{ $ticket->subject }}</h1>@if ($ticket->shipment)<p class="mt-2 text-xs text-slate-300">مرتبطة بالشحنة {{ $ticket->shipment->tracking_number }}</p>@endif</div><span class="status-pill">{{ $ticket->status === 'closed' ? 'مغلقة' : 'مفتوحة' }}</span></div>
    <section class="mt-6 space-y-4">
        @foreach ($ticket->messages as $message)
            <article class="rounded-2xl border border-slate-200 {{ $message->sender_id === auth()->id() ? 'bg-white' : 'bg-sky-50/60' }} p-5"><div class="flex items-center justify-between gap-3"><strong class="text-sm text-slate-800">{{ $message->sender_id === auth()->id() ? 'أنت' : $message->sender->name }}</strong><time class="text-xs text-slate-400">{{ $message->created_at?->timezone('Africa/Khartoum')->format('Y/m/d - H:i') }}</time></div><p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $message->message }}</p></article>
        @endforeach
    </section>
    @if ($ticket->status !== 'closed')
        <form method="POST" action="{{ route('customer.support.reply', $ticket) }}" class="form-panel mt-6"><h2 class="form-heading">إضافة رد</h2>@csrf<textarea class="form-input mt-4 min-h-28" name="message" placeholder="اكتب ردك هنا..." required></textarea><div class="mt-4 flex justify-end"><button class="min-h-11 rounded-xl bg-[#0b4f8a] px-6 text-sm font-bold text-white transition hover:bg-[#083c6a]" type="submit">إرسال الرد</button></div></form>
    @else
        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">هذه التذكرة مغلقة ولا تستقبل ردوداً جديدة.</div>
    @endif
</div>
@endsection
