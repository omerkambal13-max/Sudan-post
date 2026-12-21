@extends('layouts.admin')

@section('title', 'أنواع الخدمات | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">إعدادات الخدمات</span><h1 class="section-title">أنواع الخدمات</h1><p class="mt-2 text-sm text-slate-600">أدر الخدمات وحدود الوزن والمدة التقديرية. التعطيل يحفظ السجلات السابقة وقواعد الأسعار المرتبطة.</p></div>
    <a href="{{ route('admin.service-types.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إضافة نوع خدمة</a>
</div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_auto]">
    <label class="sr-only" for="service-type-search">البحث في الخدمات</label>
    <input class="form-input" id="service-type-search" name="search" value="{{ $search }}" placeholder="ابحث برمز الخدمة أو اسمها">
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">بحث</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($serviceTypes->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-600">لا توجد أنواع خدمات مطابقة.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الخدمة</th><th class="px-5 py-4">النطاق</th><th class="px-5 py-4">حدود الوزن</th><th class="px-5 py-4">المدة التقديرية</th><th class="px-5 py-4">قواعد التسعير</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($serviceTypes as $serviceType)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $serviceType->name_ar }}</strong><span class="mt-1 block font-mono text-xs text-slate-500">{{ $serviceType->code }}</span></td>
                            <td class="px-5 py-4 text-slate-700">داخلي</td>
                            <td class="px-5 py-4 text-slate-700">{{ number_format((float) $serviceType->min_weight_kg, 3) }} – {{ $serviceType->max_weight_kg === null ? 'بلا حد أعلى' : number_format((float) $serviceType->max_weight_kg, 3) }} كجم</td>
                            <td class="px-5 py-4 text-slate-700">{{ $serviceType->estimated_days ? $serviceType->estimated_days . ' أيام' : 'غير محددة' }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $serviceType->pricing_rules_count }}</td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $serviceType->is_active, 'bg-slate-100 text-slate-700' => ! $serviceType->is_active])>{{ $serviceType->is_active ? 'متاحة' : 'معطلة' }}</span></td>
                            <td class="px-5 py-4"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.service-types.edit', $serviceType) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $serviceTypes->links() }}</div>
    @endif
</section>
@endsection
