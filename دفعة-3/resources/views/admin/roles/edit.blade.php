@extends('layouts.admin')

@section('title', 'عرض الدور | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('admin.roles.index') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950">العودة إلى الأدوار</a>
    <section class="form-panel mt-5">
        <span class="section-kicker">إدارة الوصول</span>
        <h1 class="section-title">{{ $role->label_ar }}</h1>
        <p class="mt-2 font-mono text-xs text-slate-600">{{ $role->name }}</p>
        @if ($protected)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-7 text-amber-950">هذا دور أساسي يستخدمه النظام. لا يمكن تعديل صلاحياته أو حذفه من هذه الشاشة.</div>
            <div class="mt-6"><h2 class="form-heading">الصلاحيات الحالية</h2><div class="mt-3 flex flex-wrap gap-2">@foreach ($role->permissions as $permission)<span class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-900">{{ $permission->label_ar }} <small class="font-mono">({{ $permission->name }})</small></span>@endforeach</div></div>
        @else
            <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-7 space-y-6">
                @csrf
                @method('PUT')
                <div><label class="form-label" for="label_ar">اسم الدور بالعربية</label><input class="form-input" id="label_ar" name="label_ar" value="{{ old('label_ar', $role->label_ar) }}" maxlength="120" required></div>
                <div><label class="form-label" for="description">وصف الدور</label><textarea class="form-input min-h-24" id="description" name="description" maxlength="500">{{ old('description', $role->description) }}</textarea></div>
                <fieldset>
                    <legend class="form-heading">الصلاحيات</legend>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach ($permissions as $permission)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm transition hover:border-sky-300 hover:bg-sky-50">
                                <input class="mt-1 h-4 w-4 accent-sky-700" type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" @checked(in_array($permission->id, old('permission_ids', $role->permissions->modelKeys())))>
                                <span><strong class="block text-slate-900">{{ $permission->label_ar }}</strong><small class="mt-1 block font-mono text-xs text-slate-600">{{ $permission->name }}</small></span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.roles.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white transition hover:bg-[#0b2a57]" type="submit">حفظ التعديلات</button></div>
            </form>
        @endif
    </section>
</div>
@endsection
