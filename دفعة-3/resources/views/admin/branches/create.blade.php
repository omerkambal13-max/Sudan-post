@extends('layouts.admin')

@section('title', 'إضافة فرع | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl"><a href="{{ route('admin.branches.index') }}" class="text-sm font-bold text-sky-800">العودة إلى إدارة الفروع</a><section class="form-panel mt-5"><span class="section-kicker">الشبكة البريدية</span><h1 class="section-title">إضافة فرع</h1><p class="mt-2 text-sm leading-6 text-slate-600">يرتبط الفرع بمدينة وولاية نشطتين. تُحفظ البيانات كتجريبية افتراضياً حتى توثيق مصدرها.</p>@include('admin.branches._form', ['action' => route('admin.branches.store'), 'method' => 'POST', 'submitLabel' => 'حفظ الفرع', 'branch' => null, 'locationLocked' => false])</section></div>
@endsection
