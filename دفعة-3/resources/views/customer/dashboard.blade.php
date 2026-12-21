@extends('layouts.customer')

@section('title', 'لوحة العميل | البريد الوطني السوداني')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">مساحتي</span><h1 class="section-title">مرحباً، {{ auth()->user()->name }}</h1><p class="mt-2 text-sm text-slate-500">تابع طلباتك وأنشئ شحنة جديدة بسهولة.</p></div>
    <a href="{{ route('customer.shipments.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg shadow-sky-900/10 transition hover:bg-[#083c6a]">+ إنشاء طلب شحن</a>
</div>
<section class="mt-8 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-400">إجمالي الطلبات</p><p class="mt-2 text-3xl font-extrabold text-[#071b3a]">{{ $shipmentRequests->total() }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-400">قيد المراجعة</p><p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $shipmentRequests->getCollection()->where('status', 'pending_review')->count() }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-400">تم إصدار التتبع</p><p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $shipmentRequests->getCollection()->filter(fn ($item) => $item->shipment)->count() }}</p></div>
</section>
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5"><h2 class="font-bold text-slate-900">آخر طلبات الشحن</h2><span class="text-xs text-slate-400">بيانات حسابك فقط</span></div>
    @if ($shipmentRequests->isEmpty())
        <div class="px-5 py-16 text-center"><p class="font-bold text-slate-700">لا توجد طلبات شحن بعد</p><p class="mt-2 text-sm text-slate-400">ابدأ بإنشاء أول طلب لك.</p></div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-right text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="px-5 py-4 font-semibold">الطلب</th><th class="px-5 py-4 font-semibold">الخدمة</th><th class="px-5 py-4 font-semibold">الحالة</th><th class="px-5 py-4 font-semibold">التتبع</th><th class="px-5 py-4"></th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($shipmentRequests as $item)<tr class="transition hover:bg-slate-50/70"><td class="px-5 py-4"><span class="font-bold text-slate-800">{{ $item->public_id }}</span><small class="mt-1 block text-xs text-slate-400">{{ $item->created_at?->format('Y/m/d') }}</small></td><td class="px-5 py-4 text-slate-600">{{ $item->serviceType?->name_ar ?? '—' }}</td><td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $item->status === 'pending_review' ? 'بانتظار المراجعة' : $item->status }}</span></td><td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $item->shipment?->tracking_number ?? 'لم يصدر بعد' }}</td><td class="px-5 py-4"><a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('customer.shipments.show', $item) }}">عرض التفاصيل</a></td></tr>@endforeach</tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $shipmentRequests->links() }}</div>
    @endif
</section>
@endsection
