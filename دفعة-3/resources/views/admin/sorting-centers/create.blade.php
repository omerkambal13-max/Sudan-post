@extends('layouts.admin')

@section('title', 'إضافة مركز فرز | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البنية التشغيلية</span><h1 class="section-title">إضافة مركز فرز</h1><p class="mt-2 text-sm text-slate-600">اختر فرعاً نشطاً لم يتم ربطه بمركز فرز؛ رمز المركز ثابت بعد الحفظ.</p></div>
<form method="POST" action="{{ route('admin.sorting-centers.store') }}" class="form-panel mt-7 space-y-6">
    @csrf
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="form-label" for="branch_id">الفرع</label>
            <select class="form-input" id="branch_id" name="branch_id" required><option value="">اختر فرعاً نشطاً</option>@foreach ($branches as $branch)<option value="{{ $branch->id }}" @selected((string) old('branch_id') === (string) $branch->id)>{{ $branch->name_ar }} · {{ $branch->code }}</option>@endforeach</select>
            @if ($branches->isEmpty())<p class="form-help text-amber-800">جميع الفروع النشطة مرتبطة بمراكز فرز، أو لا توجد فروع نشطة متاحة.</p>@endif
        </div>
        <div><label class="form-label" for="center_code">رمز مركز الفرز</label><input class="form-input font-mono uppercase" id="center_code" name="center_code" value="{{ old('center_code') }}" maxlength="40" pattern="[A-Za-z0-9][A-Za-z0-9_-]*" required><p class="form-help">يُحفظ بالأحرف الكبيرة ولا يمكن تغيير الرمز لاحقاً.</p></div>
    </div>
    <fieldset class="rounded-xl border border-slate-200 p-4"><legend class="px-2 text-sm font-extrabold text-slate-800">قدرات مركز الفرز</legend><div class="grid gap-3 sm:grid-cols-2">
        @foreach (['domestic_sorting' => 'فرز داخلي', 'international_sorting' => 'فرز دولي', 'return_processing' => 'معالجة المرتجعات', 'temporary_storage' => 'تخزين مؤقت'] as $value => $label)
            <label class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 text-sm font-bold text-slate-700"><input type="checkbox" name="capabilities[]" value="{{ $value }}" @checked(in_array($value, old('capabilities', []), true))>{{ $label }}</label>
        @endforeach
    </div></fieldset>
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') === '1')> المركز نشط ويمكن استخدامه تشغيلياً</label>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.sorting-centers.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white" type="submit">حفظ مركز الفرز</button></div>
</form>
@endsection
