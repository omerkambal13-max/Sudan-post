@extends('layouts.admin')

@section('title', 'الدعم والشكاوى | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">خدمة العملاء</span><h1 class="section-title">تذاكر الدعم والشكاوى</h1><p class="mt-2 text-sm text-slate-600">تابع تذاكر العملاء، أولويتها، إسنادها، وحالتها دون حذفها.</p></div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-2 xl:grid-cols-[1fr_180px_180px_auto]">
    <input class="form-input" name="search" value="{{ $search }}" placeholder="رقم التذكرة أو اسم العميل">
    <select class="form-input" name="status"><option value="">كل الحالات</option>@foreach (['open' => 'مفتوحة', 'pending' => 'قيد المعالجة', 'closed' => 'مغلقة'] as $value => $label)<option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>@endforeach</select>
    <select class="form-input" name="priority"><option value="">كل الأولويات</option>@foreach (['low' => 'منخفضة', 'normal' => 'عادية', 'high' => 'مرتفعة', 'urgent' => 'عاجلة'] as $value => $label)<option value="{{ $value }}" @selected($priority === $value)>{{ $label }}</option>@endforeach</select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($tickets->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد تذاكر مطابقة.</div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[950px] text-right text-sm">
            <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">التذكرة</th><th class="px-5 py-4">العميل</th><th class="px-5 py-4">الأولوية</th><th class="px-5 py-4">المسؤول</th><th class="px-5 py-4">الردود</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($tickets as $ticket)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4"><strong class="block text-slate-900">{{ $ticket->subject }}</strong><span class="mt-1 block font-mono text-xs text-slate-500">{{ $ticket->ticket_number }}</span></td>
                        <td class="px-5 py-4"><span class="block">{{ $ticket->user?->name }}</span><span class="text-xs text-slate-500">{{ $ticket->shipment?->tracking_number ?: 'بدون شحنة' }}</span></td>
                        <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-slate-100 text-slate-700' => $ticket->priority === 'low', 'bg-sky-50 text-sky-800' => $ticket->priority === 'normal', 'bg-amber-50 text-amber-900' => $ticket->priority === 'high', 'bg-red-50 text-red-800' => $ticket->priority === 'urgent'])>{{ ['low' => 'منخفضة', 'normal' => 'عادية', 'high' => 'مرتفعة', 'urgent' => 'عاجلة'][$ticket->priority] ?? $ticket->priority }}</span></td>
                        <td class="px-5 py-4">{{ $ticket->assignedTo?->name ?: 'غير مسندة' }}</td>
                        <td class="px-5 py-4">{{ $ticket->messages_count }}</td>
                        <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $ticket->status === 'open', 'bg-amber-50 text-amber-900' => $ticket->status === 'pending', 'bg-slate-100 text-slate-700' => $ticket->status === 'closed'])>{{ ['open' => 'مفتوحة', 'pending' => 'قيد المعالجة', 'closed' => 'مغلقة'][$ticket->status] ?? $ticket->status }}</span></td>
                        <td class="px-5 py-4"><a class="font-bold text-sky-800" href="{{ route('admin.support.show', $ticket) }}">فتح</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $tickets->links() }}</div>
    @endif
</section>
@endsection
