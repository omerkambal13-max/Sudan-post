@extends('layouts.admin')

@section('title', 'سجل التدقيق | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">الامتثال والتدقيق</span><h1 class="section-title">سجل التدقيق</h1><p class="mt-2 text-sm leading-6 text-slate-600">سجل للقراءة فقط للعمليات الحساسة. لا تسمح نماذج السجل بتعديل أو حذف السجلات السابقة.</p></div>
<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1fr_220px_auto]">
    <input class="form-input" name="search" value="{{ $search }}" placeholder="المستخدم أو نوع السجل">
    <input class="form-input" name="action" value="{{ $action }}" placeholder="الإجراء، مثل support.ticket">
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700" type="submit">تصفية</button>
</form>
<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($records->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد سجلات تدقيق مطابقة.</div>
    @else
        <div class="overflow-x-auto"><table class="w-full min-w-[1000px] text-right text-sm">
            <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الإجراء</th><th class="px-5 py-4">المستخدم</th><th class="px-5 py-4">الكيان</th><th class="px-5 py-4">التغييرات</th><th class="px-5 py-4">المصدر</th><th class="px-5 py-4">الوقت</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($records as $record)
                    <tr class="align-top hover:bg-slate-50/70">
                        <td class="px-5 py-4"><span class="font-mono text-xs font-bold text-slate-800">{{ $record->action }}</span></td>
                        <td class="px-5 py-4">{{ $record->user?->name ?: 'النظام' }}<span class="mt-1 block text-xs text-slate-500">{{ $record->ip_address ?: '—' }}</span></td>
                        <td class="px-5 py-4"><span class="block text-xs text-slate-500">{{ class_basename($record->subject_type) }}</span><span class="mt-1 block font-mono text-xs">#{{ $record->subject_id }}</span></td>
                        <td class="px-5 py-4"><details><summary class="cursor-pointer text-xs font-bold text-sky-800">عرض القيم</summary><div class="mt-2 max-w-sm space-y-2 text-xs"><p><strong>القديم:</strong> {{ json_encode($record->old_values, JSON_UNESCAPED_UNICODE) ?: '—' }}</p><p><strong>الجديد:</strong> {{ json_encode($record->new_values, JSON_UNESCAPED_UNICODE) ?: '—' }}</p></div></details></td>
                        <td class="px-5 py-4 max-w-48 truncate text-xs text-slate-500" title="{{ $record->user_agent }}">{{ $record->user_agent ?: '—' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">{{ $record->created_at?->format('Y/m/d H:i:s') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $records->links() }}</div>
    @endif
</section>
@endsection
