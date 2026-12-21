@extends('layouts.admin')

@section('title', 'تقييمات الشحنات | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">رضا العملاء</span><h1 class="section-title">تقييمات الشحنات</h1><p class="mt-2 text-sm text-slate-600">قراءة التقييمات النهائية. لا يمكن تعديل أو حذف تقييم أرسله العميل.</p></div>
<section class="mt-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-500">عدد التقييمات</p><p class="mt-2 text-3xl font-extrabold text-[#071b3a]">{{ $summary['count'] }}</p></div>
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5"><p class="text-xs text-amber-700">المعدل العام</p><p class="mt-2 text-3xl font-extrabold text-amber-900">{{ $summary['average'] ? number_format((float) $summary['average'], 2) : '—' }} / 5</p></div>
    <div class="rounded-2xl border border-sky-200 bg-sky-50 p-5"><p class="text-xs text-sky-700">نطاق التقييم</p><p class="mt-2 text-3xl font-extrabold text-sky-900">1 - 5</p></div>
</section>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_180px_auto]">
    <input class="form-input" name="search" value="{{ $search }}" placeholder="العميل أو رقم التتبع أو التعليق">
    <select class="form-input" name="rating"><option value="">كل الدرجات</option>@for ($value = 5; $value >= 1; $value--)<option value="{{ $value }}" @selected($rating === $value)>{{ $value }} نجوم</option>@endfor</select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($reviews->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد تقييمات مطابقة.</div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-right text-sm">
            <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">العميل</th><th class="px-5 py-4">الشحنة والمسار</th><th class="px-5 py-4">التقييم</th><th class="px-5 py-4">التعليق</th><th class="px-5 py-4">التاريخ</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($reviews as $review)
                    <tr class="align-top">
                        <td class="px-5 py-4"><strong class="block">{{ $review->customer?->name }}</strong><span class="mt-1 block text-xs text-slate-500">{{ $review->customer?->phone ?: '—' }}</span></td>
                        <td class="px-5 py-4"><span class="font-mono text-xs font-bold">{{ $review->shipment?->tracking_number }}</span><span class="mt-1 block text-xs text-slate-500">{{ $review->shipment?->originBranch?->name_ar }} ← {{ $review->shipment?->destinationBranch?->name_ar }}</span></td>
                        <td class="px-5 py-4"><span class="text-lg font-extrabold text-amber-700">{{ $review->rating }} / 5</span></td>
                        <td class="max-w-sm px-5 py-4 text-slate-700">{{ $review->comment ?: 'لا يوجد تعليق' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">{{ $review->created_at?->format('Y/m/d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $reviews->links() }}</div>
    @endif
</section>
@endsection
