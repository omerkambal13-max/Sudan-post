@extends('layouts.admin')

@section('title', 'إدارة الفروع | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">الشبكة البريدية</span><h1 class="section-title">إدارة الفروع</h1><p class="mt-2 text-sm text-slate-600">أدر مواقع الفروع وحالتها. لا يُحذف الفرع؛ وتعطيله يمنع اختياره للعمليات الجديدة مع إبقاء تاريخه محفوظاً.</p></div>
    <a href="{{ route('admin.branches.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إضافة فرع</a>
</div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_200px_auto]">
    <label class="sr-only" for="branch-search">البحث في الفروع</label>
    <input class="form-input" id="branch-search" name="search" value="{{ $search }}" placeholder="ابحث برمز الفرع أو اسمه">
    <label class="sr-only" for="branch-status">حالة الفرع</label>
    <select class="form-input" id="branch-status" name="status"><option value="">كل الحالات</option><option value="active" @selected($status === 'active')>نشط</option><option value="inactive" @selected($status === 'inactive')>معطل</option></select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($branches->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-600">لا توجد فروع مطابقة.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الفرع</th><th class="px-5 py-4">الموقع</th><th class="px-5 py-4">بيانات الاتصال</th><th class="px-5 py-4">الموظفون</th><th class="px-5 py-4">مصدر البيانات</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($branches as $branch)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $branch->name_ar }}</strong><span class="mt-1 block font-mono text-xs text-slate-500">{{ $branch->code }}</span></td>
                            <td class="px-5 py-4 text-slate-700">{{ $branch->state?->name_ar }} · {{ $branch->city?->name_ar }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $branch->phone ?: '—' }}<span class="block max-w-64 truncate text-xs text-slate-500">{{ $branch->address ?: 'لا يوجد عنوان مسجل' }}</span></td>
                            <td class="px-5 py-4 text-slate-700">{{ $branch->users_count }}</td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-amber-50 text-amber-900' => $branch->is_demo, 'bg-sky-50 text-sky-900' => ! $branch->is_demo])>{{ $branch->is_demo ? 'تجريبي' : 'غير تجريبي' }}</span></td>
                            <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $branch->is_active, 'bg-slate-100 text-slate-700' => ! $branch->is_active])>{{ $branch->is_active ? 'نشط' : 'معطل' }}</span></td>
                            <td class="px-5 py-4"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.branches.edit', $branch) }}">تعديل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $branches->links() }}</div>
    @endif
</section>
@endsection
