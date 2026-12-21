@extends('layouts.admin')

@section('title', 'بيانات النقل | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">التشغيل</span><h1 class="section-title">بيانات النقل</h1><p class="mt-2 text-sm text-slate-500">أنشئ بيانات النقل وتابع الإرسال والاستلام بين الفروع.</p></div>
    <div class="flex gap-2"><form method="GET" class="flex gap-2"><select class="form-input min-h-11 w-auto" name="status"><option value="">كل الحالات</option><option value="draft" @selected($status === 'draft')>مسودة</option><option value="dispatched" @selected($status === 'dispatched')>مرسل</option><option value="arrived" @selected($status === 'arrived')>واصل</option><option value="closed" @selected($status === 'closed')>مغلق</option></select><button class="rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700" type="submit">تصفية</button></form><a class="rounded-xl bg-[#071b3a] px-4 py-3 text-sm font-bold text-white" href="{{ route('admin.transfers.create') }}">بيان نقل جديد</a></div>
</div>
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($transfers->isEmpty())
        <div class="px-5 py-16 text-center"><p class="font-bold text-slate-700">لا توجد بيانات نقل</p><p class="mt-2 text-sm text-slate-400">أنشئ بياناً جديداً لبدء تشغيل الشحنات.</p></div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-right text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="px-5 py-4">البيان</th><th class="px-5 py-4">المسار</th><th class="px-5 py-4">عدد الشحنات</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($transfers as $transfer)<tr class="transition hover:bg-slate-50/70"><td class="px-5 py-4"><span class="font-mono text-xs font-bold">{{ $transfer->transfer_number }}</span><small class="mt-1 block text-xs text-slate-400">{{ $transfer->created_at?->format('Y/m/d') }}</small></td><td class="px-5 py-4">{{ $transfer->originBranch?->name_ar }} <span class="text-slate-400">←</span> {{ $transfer->destinationBranch?->name_ar }}</td><td class="px-5 py-4">{{ $transfer->items_count }}</td><td class="px-5 py-4"><span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ ['draft' => 'مسودة', 'dispatched' => 'مرسل', 'arrived' => 'واصل', 'closed' => 'مغلق'][$transfer->status] ?? $transfer->status }}</span></td><td class="px-5 py-4"><a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('admin.transfers.show', $transfer) }}">فتح البيان</a></td></tr>@endforeach</tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $transfers->links() }}</div>
    @endif
</section>
@endsection
