@extends('layouts.admin')

@section('title', 'إضافة نوع خدمة | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl"><a href="{{ route('admin.service-types.index') }}" class="text-sm font-bold text-sky-800">العودة إلى أنواع الخدمات</a><section class="form-panel mt-5"><span class="section-kicker">إعدادات الخدمات</span><h1 class="section-title">إضافة نوع خدمة</h1><p class="mt-2 text-sm leading-6 text-slate-600">أدخل بيانات الخدمة وحدود الوزن التي ستُطبق على طلبات العملاء.</p>@include('admin.service-types._form', ['action' => route('admin.service-types.store'), 'method' => 'POST', 'submitLabel' => 'حفظ الخدمة', 'serviceType' => null])</section></div>
@endsection
