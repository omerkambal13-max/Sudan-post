@extends('layouts.admin')

@section('title', 'قواعد التسعير | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">الخدمات والأسعار</span><h1 class="section-title">قواعد التسعير</h1><p class="mt-2 text-sm text-slate-600">القاعدة الأكثر تحديداً للمسار تطبق أولاً، ثم القاعدة العامة عند عدم وجودها.</p></div>
    <a href="{{ route('admin.pricing-rules.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إضافة قاعدة سعر</a>
</div>
<div class="mt-5 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-7 text-sky-950">
    السعر يحسب عند مراجعة الطلب بعد تحديد فرعي المصدر والوجهة: <strong>الرسم الأساسي + رسم الوزن فوق الحد الأدنى</strong>، مع احتساب كسري دقيق. المبلغ المرسل من المتصفح لا يعتمد كسعر نهائي.
</div>
<section class="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($rules->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-600">لا توجد قواعد تسعير. أضف قاعدة قبل قبول طلبات الشحن.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الخدمة والمسار</th><th class="px-5 py-4">حدود الوزن</th><th class="px-5 py-4">الرسم الأساسي</th><th class="px-5 py-4">لكل كجم إضافي</th><th class="px-5 py-4">فترة السريان</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rules as $rule)
                        <tr class="hover:bg-slate-50/70">
                            @php
                                $statusLabel = ! $rule->is_active
                                    ? 'معطلة'
                                    : ($rule->effective_from->gt(today())
                                        ? 'مجدولة'
                                        : (($rule->effective_to && $rule->effective_to->lt(today())) ? 'منتهية' : 'سارية'));
                            @endphp
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $rule->serviceType?->name_ar }}</strong><small class="block text-xs text-slate-600">{{ $rule->originState?->name_ar ?? 'كل الولايات' }} ← {{ $rule->destinationState?->name_ar ?? 'كل الولايات' }}</small></td>
                            <td class="px-5 py-4 text-slate-800">{{ $rule->min_weight_kg }}–{{ $rule->max_weight_kg }} كجم</td>
                            <td class="px-5 py-4 font-bold text-slate-900">{{ number_format((float) $rule->base_fee, 2) }} {{ $rule->currency_code }}</td>
                            <td class="px-5 py-4 text-slate-800">{{ number_format((float) $rule->fee_per_extra_kg, 2) }} {{ $rule->currency_code }}</td>
                            <td class="px-5 py-4 text-xs text-slate-700">{{ $rule->effective_from?->format('Y/m/d') }} – {{ $rule->effective_to?->format('Y/m/d') ?? 'مفتوحة' }}</td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $statusLabel === 'سارية', 'bg-amber-50 text-amber-900' => $statusLabel === 'مجدولة', 'bg-slate-100 text-slate-700' => $statusLabel === 'معطلة', 'bg-rose-50 text-rose-800' => $statusLabel === 'منتهية'])>{{ $statusLabel }}</span></td>
                            <td class="px-5 py-4"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.pricing-rules.edit', $rule) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $rules->links() }}</div>
    @endif
</section>
@endsection
