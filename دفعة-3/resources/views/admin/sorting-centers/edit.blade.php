@extends('layouts.admin')

@section('title', 'تعديل مركز فرز | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البنية التشغيلية</span><h1 class="section-title">تعديل مركز الفرز: {{ $sortingCenter->center_code }}</h1><p class="mt-2 text-sm text-slate-600">الفرع والرمز ثابتان للحفاظ على سجلات التشغيل؛ يمكنك تحديث القدرات والحالة فقط.</p></div>
<form method="POST" action="{{ route('admin.sorting-centers.update', $sortingCenter) }}" class="form-panel mt-7 space-y-6">
    @csrf
    @method('PUT')
    <div class="grid gap-5 sm:grid-cols-2">
        <div><span class="form-label">الفرع المرتبط</span><p class="form-input bg-slate-50">{{ $sortingCenter->branch?->name_ar }} · {{ $sortingCenter->branch?->code }}</p></div>
        <div><span class="form-label">رمز المركز الثابت</span><p class="form-input bg-slate-50 font-mono">{{ $sortingCenter->center_code }}</p></div>
    </div>
    <fieldset class="rounded-xl border border-slate-200 p-4"><legend class="px-2 text-sm font-extrabold text-slate-800">قدرات مركز الفرز</legend><div class="grid gap-3 sm:grid-cols-2">
        @foreach (['domestic_sorting' => 'فرز داخلي', 'international_sorting' => 'فرز دولي', 'return_processing' => 'معالجة المرتجعات', 'temporary_storage' => 'تخزين مؤقت'] as $value => $label)
            <label class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 text-sm font-bold text-slate-700"><input type="checkbox" name="capabilities[]" value="{{ $value }}" @checked(in_array($value, old('capabilities', $sortingCenter->capabilities ?? []), true))>{{ $label }}</label>
        @endforeach
    </div></fieldset>
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $sortingCenter->is_active ? '1' : '0') === '1')> المركز نشط ويمكن استخدامه تشغيلياً</label>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.sorting-centers.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white" type="submit">حفظ التعديلات</button></div>
</form>
@endsection
