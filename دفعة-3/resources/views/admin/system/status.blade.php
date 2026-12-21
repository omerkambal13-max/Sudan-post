@extends('layouts.admin')

@section('title', 'حالة النظام | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">تشغيل المنصة</span><h1 class="section-title">حالة النظام والجاهزية</h1><p class="mt-2 text-sm text-slate-600">فحص تشخيصي للمكونات المتاحة لهذا التطبيق. لا يعرض هذه الصفحة بيانات حساسة للمستخدمين غير المشرفين العامين.</p></div>

<section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div @class(['rounded-2xl border p-5', 'border-emerald-200 bg-emerald-50' => $overall, 'border-red-200 bg-red-50' => ! $overall])>
        <p class="text-xs text-slate-500">الحالة العامة</p><p class="mt-2 text-xl font-extrabold {{ $overall ? 'text-emerald-800' : 'text-red-800' }}">{{ $overall ? 'جاهز' : 'يتطلب مراجعة' }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-500">البيئة</p><p class="mt-2 font-extrabold text-slate-900">{{ $environment }}</p></div>
    <div @class(['rounded-2xl border p-5', 'border-amber-200 bg-amber-50' => $debug, 'border-slate-200 bg-white' => ! $debug])><p class="text-xs text-slate-500">DEBUG</p><p class="mt-2 font-extrabold {{ $debug ? 'text-amber-900' : 'text-slate-900' }}">{{ $debug ? 'مفعّل؛ لا ينصح للإنتاج' : 'معطّل' }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-500">وقت الفحص</p><p class="mt-2 font-mono text-sm text-slate-800">{{ now()->format('Y/m/d H:i:s') }}</p></div>
</section>

<section class="mt-6 grid gap-5 lg:grid-cols-2">
    <div class="form-panel">
        <h2 class="form-heading">فحوصات المكونات</h2>
        <dl class="mt-5 divide-y divide-slate-100">
            @foreach ($checks as $label => $ok)
                <div class="flex items-center justify-between gap-4 py-4"><dt class="text-sm text-slate-700">{{ $label }}</dt><dd @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-800' => $ok, 'bg-red-50 text-red-800' => ! $ok])>{{ $ok ? 'سليم' : 'مطلوب' }}</dd></div>
            @endforeach
        </dl>
    </div>
    <div class="form-panel">
        <h2 class="form-heading">تكوين البنية التشغيلية</h2>
        <dl class="mt-5 space-y-4 text-sm">
            <div class="flex justify-between gap-4 border-b border-slate-100 pb-3"><dt class="text-slate-500">Queue</dt><dd class="font-mono text-slate-800">{{ $queueConnection }}</dd></div>
            <div class="flex justify-between gap-4 border-b border-slate-100 pb-3"><dt class="text-slate-500">Cache</dt><dd class="font-mono text-slate-800">{{ $cacheStore }}</dd></div>
            <div class="flex justify-between gap-4 border-b border-slate-100 pb-3"><dt class="text-slate-500">Session</dt><dd class="font-mono text-slate-800">{{ $sessionDriver }}</dd></div>
        </dl>
        <div class="mt-5 rounded-xl border border-sky-100 bg-sky-50 p-4 text-xs leading-6 text-sky-900">الإشعارات الداخلية تعمل متزامنة حالياً. عند استخدام Queue، شغّل العامل واعتمد نفس الإعدادات على Web والـWorker.</div>
    </div>
</section>
@endsection
