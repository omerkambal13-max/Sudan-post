@extends('layouts.admin')

@section('title', 'إدارة الموظفين | لوحة الإدارة')

@section('content')
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end"><div><span class="section-kicker">إدارة الحسابات</span><h1 class="section-title">إدارة الموظفين</h1><p class="mt-2 text-sm text-slate-600">أدر حالة الحساب والأدوار والفروع المعيّنة لكل موظف.</p></div><div class="flex flex-wrap gap-3"><a class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-50" href="{{ route('admin.roles.index') }}">إدارة الأدوار والصلاحيات</a><a class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071b3a] px-4 text-sm font-bold text-white transition hover:bg-[#0b2a57]" href="{{ route('admin.users.create') }}">إضافة موظف</a></div></div>
<form method="GET" class="mt-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-[1.4fr_1fr_1fr_auto]">
    <input class="form-input" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو البريد أو الهاتف">
    <select class="form-input" name="status"><option value="">كل الحالات</option><option value="active" @selected($status === 'active')>نشط</option><option value="inactive" @selected($status === 'inactive')>غير نشط</option></select>
    <select class="form-input" name="role"><option value="">كل الأدوار</option>@foreach ($roles as $roleOption)<option value="{{ $roleOption->name }}" @selected($role === $roleOption->name)>{{ $roleOption->label_ar }}</option>@endforeach</select>
    <button class="min-h-11 rounded-xl bg-slate-100 px-5 text-sm font-bold text-slate-700 hover:bg-slate-200" type="submit">بحث</button>
</form>
<section class="mt-8 grid gap-5">
    @forelse ($employees as $employee)
        <form method="POST" action="{{ route('admin.users.update', $employee) }}" class="form-panel">
            @csrf
            @method('PUT')
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div><h2 class="form-heading">{{ $employee->name }}</h2><p class="mt-1 text-xs text-slate-400">{{ $employee->email ?? $employee->phone ?? 'بدون وسيلة اتصال' }} · {{ $employee->branches_count }} فرع معيّن</p></div>
                <div class="flex items-center gap-3"><label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="hidden" name="is_active" value="0"><input class="h-4 w-4 accent-emerald-600" type="checkbox" name="is_active" value="1" @checked($employee->is_active)> حساب نشط</label><button class="min-h-11 rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]" type="submit">حفظ التغييرات</button></div>
            </div>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($roles as $role)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm transition hover:border-sky-300 hover:bg-sky-50"><input class="h-4 w-4 accent-sky-700" type="checkbox" name="role_ids[]" value="{{ $role->id }}" @checked($employee->roles->contains($role->id))><span><strong class="block text-slate-800">{{ $role->label_ar }}</strong><small class="text-xs text-slate-400">{{ $role->name }}</small></span></label>
                @endforeach
            </div>
        </form>
    @empty
        <div class="form-panel text-center"><p class="font-bold text-slate-700">لا يوجد موظفون مسجلون</p></div>
    @endforelse
</section>
<div class="mt-6">{{ $employees->links() }}</div>
@endsection
