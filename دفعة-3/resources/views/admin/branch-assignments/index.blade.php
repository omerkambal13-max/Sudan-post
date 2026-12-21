@extends('layouts.admin')

@section('title', 'تعيين الفروع | لوحة الإدارة')

@section('content')
<div>
    <span class="section-kicker">الإدارة</span>
    <h1 class="section-title">تعيين الفروع للموظفين</h1>
    <p class="mt-2 text-sm text-slate-500">حدد الفروع التي يسمح لكل موظف تشغيل بالعمل ضمن نطاقها.</p>
</div>
<section class="mt-8 grid gap-5">
    @forelse ($employees as $employee)
        <form method="POST" action="{{ route('admin.branch-assignments.update', $employee) }}" class="form-panel">
            @csrf
            @method('PUT')
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <h2 class="form-heading">{{ $employee->name }}</h2>
                    <p class="mt-1 text-xs text-slate-400">{{ $employee->email ?? $employee->phone ?? 'بدون وسيلة اتصال' }}</p>
                </div>
                <button class="min-h-11 rounded-xl bg-[#071b3a] px-5 text-sm font-bold text-white transition hover:bg-[#0b2a57]" type="submit">حفظ التعيين</button>
            </div>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($branches as $branch)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm transition hover:border-sky-300 hover:bg-sky-50">
                        <input class="h-4 w-4 accent-sky-700" type="checkbox" name="branch_ids[]" value="{{ $branch->id }}" @checked($employee->branches->contains($branch->id))>
                        <span><strong class="block text-slate-800">{{ $branch->name_ar }}</strong><small class="text-xs text-slate-400">{{ $branch->code }}</small></span>
                    </label>
                @endforeach
            </div>
        </form>
    @empty
        <div class="form-panel text-center"><p class="font-bold text-slate-700">لا يوجد موظفون مسجلون</p></div>
    @endforelse
</section>
<div class="mt-6">{{ $employees->links() }}</div>
@endsection
