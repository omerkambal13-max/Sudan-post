@extends('layouts.admin')

@section('title', 'طلبات الشحن | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">التشغيل</span><h1 class="section-title">طلبات الشحن</h1><p class="mt-2 text-sm text-slate-500">راجع الطلبات قبل الاستلام الفعلي وإصدار رقم التتبع.</p></div>
    <form method="GET" class="flex gap-2"><select class="form-input min-h-11 w-auto" name="status"><option value="">كل الحالات</option><option value="pending_review" @selected($status === 'pending_review')>بانتظار المراجعة</option><option value="accepted" @selected($status === 'accepted')>مقبولة</option></select><button class="rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700" type="submit">تصفية</button></form>
</div>
<section class="mt-8 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">إجمالي الطلبات</p><p class="mt-3 text-3xl font-extrabold text-[#071b3a]">{{ $summary['total'] }}</p></div>
    <div class="rounded-2xl border border-amber-100 bg-amber-50/60 p-5"><p class="text-sm text-amber-700">بانتظار المراجعة</p><p class="mt-3 text-3xl font-extrabold text-amber-800">{{ $summary['pending_review'] }}</p></div>
    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5"><p class="text-sm text-emerald-700">طلبات مقبولة</p><p class="mt-3 text-3xl font-extrabold text-emerald-800">{{ $summary['accepted'] }}</p></div>
</section>
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($shipmentRequests->isEmpty())
        <div class="px-5 py-16 text-center"><p class="font-bold text-slate-700">لا توجد طلبات مطابقة</p><p class="mt-2 text-sm text-slate-400">ستظهر الطلبات الجديدة هنا.</p></div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-right text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="px-5 py-4">الطلب</th><th class="px-5 py-4">العميل</th><th class="px-5 py-4">الخدمة</th><th class="px-5 py-4">الوزن</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($shipmentRequests as $item)<tr class="transition hover:bg-slate-50/70"><td class="px-5 py-4"><span class="font-mono text-xs font-bold">{{ $item->public_id }}</span><small class="mt-1 block text-xs text-slate-400">{{ $item->created_at?->format('Y/m/d') }}</small></td><td class="px-5 py-4"><strong class="block">{{ $item->customer?->name }}</strong><small class="text-xs text-slate-400">{{ $item->customer?->phone }}</small></td><td class="px-5 py-4">{{ $item->serviceType?->name_ar ?? '—' }}</td><td class="px-5 py-4">{{ $item->declared_weight }} كجم</td><td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $item->status === 'pending_review' ? 'بانتظار المراجعة' : 'مقبولة' }}</span></td><td class="px-5 py-4"><a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('admin.shipment-requests.show', $item) }}">مراجعة</a></td></tr>@endforeach</tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $shipmentRequests->links() }}</div>
    @endif
</section>
@endsection
