@extends('layouts.admin')

@section('title', 'تفاصيل التذكرة | لوحة الإدارة')

@section('content')
<a href="{{ route('admin.support.index') }}" class="text-sm font-bold text-sky-800">← العودة للتذاكر</a>
<div class="mt-5 grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="form-panel">
        <span class="section-kicker">التذكرة {{ $ticket->ticket_number }}</span>
        <h1 class="section-title mt-2">{{ $ticket->subject }}</h1>
        <div class="mt-4 flex flex-wrap gap-2 text-xs">
            <span class="rounded-full bg-slate-100 px-3 py-1 font-bold text-slate-700">{{ $ticket->category }}</span>
            <span class="rounded-full bg-amber-50 px-3 py-1 font-bold text-amber-900">{{ $ticket->priority }}</span>
            <span class="rounded-full bg-sky-50 px-3 py-1 font-bold text-sky-800">{{ $ticket->status }}</span>
        </div>
        <div class="mt-6 divide-y divide-slate-100">
            @foreach ($ticket->messages as $message)
                <article class="py-5"><div class="flex items-center justify-between gap-3"><strong class="text-sm">{{ $message->sender?->name ?: 'مستخدم' }}</strong><time class="text-xs text-slate-400">{{ $message->created_at?->format('Y/m/d H:i') }}</time></div><p class="mt-3 whitespace-pre-wrap text-sm leading-7 text-slate-700">{{ $message->message }}</p></article>
            @endforeach
        </div>
        @if ($ticket->status !== 'closed')
            <form method="POST" action="{{ route('admin.support.reply', $ticket) }}" class="mt-5 border-t border-slate-100 pt-5">
                @csrf
                <label class="form-label" for="support-reply">رد موظف الدعم</label>
                <textarea class="form-input min-h-32" id="support-reply" name="message" maxlength="5000" required placeholder="اكتب رداً واضحاً ومختصراً للعميل"></textarea>
                <button class="mt-3 min-h-11 rounded-xl bg-sky-700 px-5 text-sm font-bold text-white" type="submit">إرسال الرد</button>
            </form>
        @else
            <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">التذكرة مغلقة؛ لا يمكن إضافة ردود جديدة.</div>
        @endif
    </section>
    <aside class="space-y-5">
        <section class="form-panel"><h2 class="form-heading">بيانات العميل</h2><dl class="mt-4 space-y-3 text-sm"><div><dt class="text-xs text-slate-500">الاسم</dt><dd class="mt-1 font-bold">{{ $ticket->user?->name }}</dd></div><div><dt class="text-xs text-slate-500">الهاتف</dt><dd class="mt-1">{{ $ticket->user?->phone ?: '—' }}</dd></div><div><dt class="text-xs text-slate-500">البريد</dt><dd class="mt-1 break-all">{{ $ticket->user?->email ?: '—' }}</dd></div><div><dt class="text-xs text-slate-500">الشحنة المرتبطه</dt><dd class="mt-1">{{ $ticket->shipment?->tracking_number ?: '—' }}</dd></div></dl></section>
        @if ($ticket->status !== 'closed')
            <section class="form-panel"><h2 class="form-heading">إسناد التذكرة</h2><form method="POST" action="{{ route('admin.support.assign', $ticket) }}" class="mt-4 space-y-3">@csrf @method('PUT')<label class="sr-only" for="assigned_to">الموظف المسؤول</label><select class="form-input" id="assigned_to" name="assigned_to" required><option value="">اختر موظفاً</option>@foreach ($staff as $employee)<option value="{{ $employee->id }}" @selected((int) $ticket->assigned_to === (int) $employee->id)>{{ $employee->name }}</option>@endforeach</select><button class="min-h-11 w-full rounded-xl bg-[#071b3a] text-sm font-bold text-white" type="submit">تحديث الإسناد</button></form></section>
            <section class="form-panel"><h2 class="form-heading">إغلاق التذكرة</h2><p class="mt-3 text-xs leading-6 text-slate-500">الإغلاق نهائي ولا يسمح بمزيد من الردود، ويُحفظ في سجل التدقيق.</p><form method="POST" action="{{ route('admin.support.close', $ticket) }}" class="mt-4" onsubmit="return confirm('هل تريد إغلاق هذه التذكرة؟')">@csrf<button class="min-h-11 w-full rounded-xl border border-red-200 text-sm font-bold text-red-700" type="submit">إغلاق التذكرة</button></form></section>
        @else
            <section class="form-panel"><p class="text-sm text-slate-600">أُغلقت التذكرة في {{ $ticket->closed_at?->format('Y/m/d H:i') ?: 'وقت غير مسجل' }}.</p></section>
        @endif
    </aside>
</div>
@endsection
