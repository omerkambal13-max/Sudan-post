@extends('layouts.admin')

@section('title', 'إضافة قاعدة تسعير | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl"><a href="{{ route('admin.pricing-rules.index') }}" class="text-sm font-bold text-sky-800">العودة إلى قواعد التسعير</a><section class="form-panel mt-5"><span class="section-kicker">الخدمات والأسعار</span><h1 class="section-title">إضافة قاعدة تسعير</h1><p class="mt-2 text-sm leading-6 text-slate-600">حدّد الخدمة والمسار ومجال الوزن وفترة السريان. اترك الولاية فارغة لتكوين قاعدة عامة.</p>@include('admin.pricing-rules._form', ['action' => route('admin.pricing-rules.store'), 'method' => 'POST', 'submitLabel' => 'حفظ القاعدة'])</section></div>
@endsection
