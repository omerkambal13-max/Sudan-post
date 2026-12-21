@extends('layouts.admin')

@section('title', 'إضافة مدينة | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">إضافة مدينة</h1><p class="mt-2 text-sm text-slate-600">اختر ولاية نشطة وأدخل بيانات تجريبية أو بيانات موثقة بمرجع مصدر.</p></div>
@include('admin.geography.cities._form', ['city' => null, 'stateLocked' => false, 'action' => route('admin.geography.cities.store'), 'method' => 'POST', 'submitLabel' => 'حفظ المدينة'])
@endsection
