@extends('layouts.admin')

@section('title', 'تعديل قاعدة تسعير | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl"><a href="{{ route('admin.pricing-rules.index') }}" class="text-sm font-bold text-sky-800">العودة إلى قواعد التسعير</a><section class="form-panel mt-5"><span class="section-kicker">الخدمات والأسعار</span><h1 class="section-title">تعديل قاعدة التسعير</h1><p class="mt-2 text-sm leading-6 text-slate-600">الرسوم المعتمدة للشحنات المقبولة محفوظة في سجل الشحنة ولا يعاد احتسابها عند تعديل القاعدة.</p>@include('admin.pricing-rules._form', ['action' => route('admin.pricing-rules.update', $pricingRule), 'method' => 'PUT', 'submitLabel' => 'حفظ التعديلات'])</section></div>
@endsection
