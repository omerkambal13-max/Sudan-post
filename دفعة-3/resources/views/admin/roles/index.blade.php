@extends('layouts.admin')

@section('title', 'الأدوار والصلاحيات | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">إدارة الوصول</span><h1 class="section-title">الأدوار والصلاحيات</h1><p class="mt-2 text-sm text-slate-600">أنشئ الأدوار وحدد صلاحياتها، ثم عيّنها للموظفين من صفحة إدارة الموظفين.</p></div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-50">إدارة الموظفين</a>
        <a href="{{ route('admin.roles.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]">إنشاء دور</a>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-7 text-sky-950">
    صلاحية <strong>تشغيل الشحنات وبيانات النقل</strong> تشمل حالياً عمليات التشغيل والتوصيل والتحصيل. لا تمنحها لدور يحتاج إلى نطاق أضيق إلا بعد مراجعة صلاحياته.
</div>

<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($roles->isEmpty())
        <div class="px-5 py-16 text-center text-sm text-slate-500">لا توجد أدوار معرفة حالياً.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-right text-sm">
                <thead class="bg-slate-50 text-xs text-slate-600"><tr><th class="px-5 py-4">الدور</th><th class="px-5 py-4">الوصف</th><th class="px-5 py-4">الصلاحيات</th><th class="px-5 py-4">المستخدمون</th><th class="px-5 py-4">الإجراءات</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($roles as $role)
                        @php($protected = in_array($role->name, ['super_admin', 'customer'], true))
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="px-5 py-4"><strong class="block text-slate-900">{{ $role->label_ar }}</strong><small class="font-mono text-xs text-slate-500">{{ $role->name }}</small>@if ($protected)<span class="mt-2 inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">دور أساسي محمي</span>@endif</td>
                            <td class="max-w-xs px-5 py-4 leading-6 text-slate-600">{{ $role->description ?? '—' }}</td>
                            <td class="px-5 py-4"><div class="flex max-w-md flex-wrap gap-2">@forelse ($role->permissions as $permission)<span class="rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-900">{{ $permission->label_ar }}</span>@empty<span class="text-xs text-slate-500">بلا صلاحيات</span>@endforelse</div></td>
                            <td class="px-5 py-4 font-bold text-slate-800">{{ number_format($role->users_count) }}</td>
                            <td class="px-5 py-4"><div class="flex items-center gap-3"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('admin.roles.edit', $role) }}">عرض / تعديل</a>@unless ($protected)<form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('هل تريد حذف هذا الدور؟')">@csrf @method('DELETE')<button class="font-bold text-red-700 hover:text-red-900" type="submit">حذف</button></form>@endunless</div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $roles->links() }}</div>
    @endif
</section>
@endsection
