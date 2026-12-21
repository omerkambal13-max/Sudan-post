@extends('layouts.admin')

@section('title', 'إدارة المدن | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">إدارة المدن</h1><p class="mt-2 text-sm leading-6 text-slate-600">اربط كل مدينة بولاية نشطة. لا تُحذف المدن؛ ولا يمكن نقل المدينة بعد ربطها بالفروع حفاظاً على التاريخ.</p></div>
    <a href="{{ route('admin.geography.cities.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إضافة مدينة</a>
</div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 xl:grid-cols-[1fr_220px_200px_auto]">
    <label class="sr-only" for="city-search">البحث في المدن</label>
    <input class="form-input" id="city-search" name="search" value="{{ $search }}" placeholder="ابحث برمز المدينة أو اسمها">
    <label class="sr-only" for="city-state">الولاية</label>
    <select class="form-input" id="city-state" name="state_id"><option value="">كل الولايات</option>@foreach ($states as $state)<option value="{{ $state->id }}" @selected($stateId === $state->id)>{{ $state->name_ar }}</option>@endforeach</select>
    <label class="sr-only" for="city-status">حالة المدينة</label>
    <select class="form-input" id="city-status" name="status"><option value="">كل الحالات</option><option value="active" @selected($status === 'active')>نشطة</option><option value="inactive" @selected($status === 'inactive')>معطلة</option></select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($cities->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-600">لا توجد مدن مطابقة.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">المدينة</th><th class="px-5 py-4">الولاية</th><th class="px-5 py-4">الفروع</th><th class="px-5 py-4">التصنيف والمصدر</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($cities as $city)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $city->name_ar }}</strong><span class="mt-1 block font-mono text-xs text-slate-500">{{ $city->code }}</span></td>
                            <td class="px-5 py-4 text-slate-700">{{ $city->state?->name_ar ?: 'ولاية غير متاحة' }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $city->branches_count }}</td>
                            <td class="px-5 py-4">
                                @if ($city->is_demo === null)
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">غير محدد</span>
                                @else
                                    <span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-amber-50 text-amber-900' => $city->is_demo, 'bg-sky-50 text-sky-900' => ! $city->is_demo])>{{ $city->is_demo ? 'تجريبية' : 'غير تجريبية' }}</span>
                                @endif
                                <span class="mt-2 block max-w-64 truncate text-xs text-slate-500" title="{{ $city->source_reference }}">{{ $city->source_reference ?: 'لا يوجد مرجع مصدر' }}</span>
                            </td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $city->is_active, 'bg-slate-100 text-slate-700' => ! $city->is_active])>{{ $city->is_active ? 'نشطة' : 'معطلة' }}</span></td>
                            <td class="px-5 py-4"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.geography.cities.edit', $city) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $cities->links() }}</div>
    @endif
</section>
@endsection
