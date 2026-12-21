@extends('layouts.admin')

@section('title', 'إدارة الولايات | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">إدارة الولايات</h1><p class="mt-2 text-sm leading-6 text-slate-600">لا تُحذف الولايات المرتبطة بالتاريخ التشغيلي. سجّل مرجع المصدر عند اعتماد بيانات غير تجريبية؛ إدخال المرجع لا يعني التحقق الآلي منه.</p></div>
    <a href="{{ route('admin.geography.states.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إضافة ولاية</a>
</div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_200px_auto]">
    <label class="sr-only" for="state-search">البحث في الولايات</label>
    <input class="form-input" id="state-search" name="search" value="{{ $search }}" placeholder="ابحث برمز الولاية أو اسمها">
    <label class="sr-only" for="state-status">حالة الولاية</label>
    <select class="form-input" id="state-status" name="status"><option value="">كل الحالات</option><option value="active" @selected($status === 'active')>نشطة</option><option value="inactive" @selected($status === 'inactive')>معطلة</option></select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($states->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-600">لا توجد ولايات مطابقة.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الولاية</th><th class="px-5 py-4">المدن</th><th class="px-5 py-4">الفروع</th><th class="px-5 py-4">التصنيف والمصدر</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($states as $state)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $state->name_ar }}</strong><span class="mt-1 block font-mono text-xs text-slate-500">{{ $state->code }}</span></td>
                            <td class="px-5 py-4 text-slate-700">{{ $state->cities_count }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $state->branches_count }}</td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-amber-50 text-amber-900' => $state->is_demo, 'bg-sky-50 text-sky-900' => ! $state->is_demo])>{{ $state->is_demo ? 'تجريبية' : 'غير تجريبية' }}</span><span class="mt-2 block max-w-64 truncate text-xs text-slate-500" title="{{ $state->source_reference }}">{{ $state->source_reference ?: 'لا يوجد مرجع مصدر' }}</span></td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $state->is_active, 'bg-slate-100 text-slate-700' => ! $state->is_active])>{{ $state->is_active ? 'نشطة' : 'معطلة' }}</span></td>
                            <td class="px-5 py-4"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.geography.states.edit', $state) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $states->links() }}</div>
    @endif
</section>
@endsection
