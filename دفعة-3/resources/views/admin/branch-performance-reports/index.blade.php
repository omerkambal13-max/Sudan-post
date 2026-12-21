@extends('layouts.admin')

@section('title', 'أداء الفروع | لوحة الإدارة')

@section('content')
<div>
    <span class="section-kicker">التشغيل</span>
    <h1 class="section-title">أداء الفروع</h1>
    <p class="mt-2 text-sm text-slate-600">مؤشرات تشغيلية لفترة التقرير، مع عرض المهام المتأخرة حالياً بصورة مستقلة.</p>
</div>

<form method="GET" class="mt-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_1fr_auto]">
    <label class="sr-only" for="period">فترة التقرير</label>
    <select class="form-input" id="period" name="period">
        <option value="7" @selected($period === '7')>آخر 7 أيام</option>
        <option value="30" @selected($period === '30')>آخر 30 يوماً</option>
        <option value="90" @selected($period === '90')>آخر 90 يوماً</option>
        <option value="all" @selected($period === 'all')>كل الفترة</option>
    </select>
    <label class="sr-only" for="branch_id">الفرع</label>
    <select class="form-input" id="branch_id" name="branch_id">
        <option value="">كل الفروع ضمن نطاقك</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id }}" @selected($selectedBranchId === $branch->id)>{{ $branch->name_ar }} ({{ $branch->code }})</option>
        @endforeach
    </select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 transition hover:bg-slate-200" type="submit">تطبيق</button>
</form>

<section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <article class="rounded-2xl border border-sky-100 bg-sky-50 p-5"><p class="text-xs font-bold text-sky-800">مهام التوصيل المنشأة</p><p class="mt-3 text-3xl font-extrabold text-sky-950">{{ number_format($summary['tasks_created']) }}</p><p class="mt-1 text-xs text-sky-800">ضمن الفترة المحددة</p></article>
    <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5"><p class="text-xs font-bold text-emerald-800">مهام مكتملة</p><p class="mt-3 text-3xl font-extrabold text-emerald-950">{{ number_format($summary['tasks_completed']) }}</p><p class="mt-1 text-xs text-emerald-800">حسب وقت الإكمال</p></article>
    <article class="rounded-2xl border border-red-100 bg-red-50 p-5"><p class="text-xs font-bold text-red-800">محاولات فاشلة</p><p class="mt-3 text-3xl font-extrabold text-red-950">{{ number_format($summary['failed_attempts']) }}</p><p class="mt-1 text-xs text-red-800">ضمن الفترة المحددة</p></article>
    <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5"><p class="text-xs font-bold text-amber-800">مهام متأخرة الآن</p><p class="mt-3 text-3xl font-extrabold text-amber-950">{{ number_format($summary['overdue_tasks']) }}</p><p class="mt-1 text-xs text-amber-800">مهام نشطة تجاوزت موعدها</p></article>
</section>

<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-[#071b3a]">تفاصيل المؤشرات حسب الفرع</h2>
        <p class="mt-1 text-xs text-slate-500">تُحسب المهام المنشأة بتاريخ إنشائها، والمكتملة بتاريخ إكمالها، والمحاولات بتاريخ تسجيلها.</p>
    </div>
    @if ($rows->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد فروع نشطة ضمن نطاقك.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600">
                    <tr><th class="px-5 py-4">الفرع</th><th class="px-5 py-4">مهام منشأة</th><th class="px-5 py-4">مهام مكتملة</th><th class="px-5 py-4">محاولات فاشلة</th><th class="px-5 py-4">متأخرة الآن</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rows as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $row['branch']->name_ar }}</strong><small class="font-mono text-xs text-slate-500">{{ $row['branch']->code }}</small></td>
                            <td class="px-5 py-4 font-bold text-slate-800">{{ number_format($row['tasks_created']) }}</td>
                            <td class="px-5 py-4 font-bold text-emerald-800">{{ number_format($row['tasks_completed']) }}</td>
                            <td class="px-5 py-4 font-bold text-red-800">{{ number_format($row['failed_attempts']) }}</td>
                            <td class="px-5 py-4 font-bold text-amber-800">{{ number_format($row['overdue_tasks']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
