@extends('layouts.admin')

@section('title', 'مراكز الفرز | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">البنية التشغيلية</span><h1 class="section-title">مراكز الفرز</h1><p class="mt-2 text-sm text-slate-600">اربط كل فرع بمركز فرز واحد وحدد قدراته التشغيلية. لا يُحذف مركز الفرز؛ عطّله عند توقف التشغيل.</p></div>
    <a href="{{ route('admin.sorting-centers.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white">إضافة مركز فرز</a>
</div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_200px_auto]">
    <input class="form-input" name="search" value="{{ $search }}" placeholder="رمز المركز أو الفرع">
    <select class="form-input" name="status"><option value="">كل الحالات</option><option value="active" @selected($status === 'active')>نشط</option><option value="inactive" @selected($status === 'inactive')>معطل</option></select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($centers->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد مراكز فرز مطابقة.</div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-right text-sm">
            <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">المركز</th><th class="px-5 py-4">الفرع المرتبط</th><th class="px-5 py-4">القدرات</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($centers as $center)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4"><strong class="block">{{ $center->center_code }}</strong></td>
                        <td class="px-5 py-4"><span class="block">{{ $center->branch?->name_ar }}</span><span class="mt-1 block font-mono text-xs text-slate-500">{{ $center->branch?->code }}</span></td>
                        <td class="px-5 py-4">
                            @forelse ($center->capabilities ?? [] as $capability)
                                <span class="mb-1 ml-1 inline-block rounded-full bg-sky-50 px-2 py-1 text-xs font-bold text-sky-800">{{ ['domestic_sorting' => 'فرز داخلي', 'international_sorting' => 'فرز دولي', 'return_processing' => 'معالجة المرتجعات', 'temporary_storage' => 'تخزين مؤقت'][$capability] ?? $capability }}</span>
                            @empty
                                <span class="text-xs text-slate-400">لا توجد قدرات مسجلة</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-4"><span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $center->is_active, 'bg-slate-100 text-slate-700' => ! $center->is_active])>{{ $center->is_active ? 'نشط' : 'معطل' }}</span></td>
                        <td class="px-5 py-4"><a class="font-bold text-sky-800" href="{{ route('admin.sorting-centers.edit', $center) }}">تعديل</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $centers->links() }}</div>
    @endif
</section>
@endsection
