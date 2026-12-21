@extends('layouts.admin')

@section('title', 'تعديل المدينة | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">تعديل المدينة: {{ $city->name_ar }}</h1><p class="mt-2 text-sm text-slate-600">الرمز ثابت للحفاظ على المراجع. الفروع المرتبطة: {{ $city->branches_count }}.</p></div>
@include('admin.geography.cities._form', ['action' => route('admin.geography.cities.update', $city), 'method' => 'PUT', 'submitLabel' => 'حفظ التعديلات'])
@endsection
