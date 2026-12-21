@extends('layouts.customer')

@section('title', 'الدعم والشكاوى | البريد الوطني السوداني')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">مركز المساعدة</span><h1 class="section-title">الدعم والشكاوى</h1><p class="mt-2 text-sm text-slate-500">تابع استفساراتك وتواصل مع فريق الدعم.</p></div>
    <a href="{{ route('customer.support.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg transition hover:bg-[#083c6a]">+ فتح تذكرة</a>
</div>
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5"><h2 class="font-bold text-slate-900">تذاكري</h2><span class="text-xs text-slate-400">تذاكر حسابك فقط</span></div>
    @if ($tickets->isEmpty())
        <div class="px-5 py-16 text-center"><p class="font-bold text-slate-700">لا توجد تذاكر دعم</p><p class="mt-2 text-sm text-slate-400">يمكنك فتح تذكرة جديدة عند الحاجة.</p></div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-right text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="px-5 py-4 font-semibold">رقم التذكرة</th><th class="px-5 py-4 font-semibold">الموضوع</th><th class="px-5 py-4 font-semibold">الأولوية</th><th class="px-5 py-4 font-semibold">الحالة</th><th class="px-5 py-4 font-semibold">الرسائل</th><th class="px-5 py-4"></th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($tickets as $ticket)<tr class="transition hover:bg-slate-50/70"><td class="px-5 py-4 font-mono text-xs font-bold text-slate-700">{{ $ticket->ticket_number }}</td><td class="px-5 py-4 font-bold text-slate-800">{{ $ticket->subject }}</td><td class="px-5 py-4 text-slate-600">{{ ['low' => 'منخفضة', 'normal' => 'عادية', 'high' => 'عالية', 'urgent' => 'عاجلة'][$ticket->priority] ?? $ticket->priority }}</td><td class="px-5 py-4"><span class="rounded-full {{ $ticket->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-emerald-50 text-emerald-700' }} px-3 py-1 text-xs font-bold">{{ $ticket->status === 'closed' ? 'مغلقة' : 'مفتوحة' }}</span></td><td class="px-5 py-4 text-slate-500">{{ $ticket->messages_count }}</td><td class="px-5 py-4"><a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('customer.support.show', $ticket) }}">عرض التذكرة</a></td></tr>@endforeach</tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $tickets->links() }}</div>
    @endif
</section>
@endsection
