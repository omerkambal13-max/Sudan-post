@extends('layouts.admin')

@section('title', 'تعديل الولاية | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">تعديل الولاية: {{ $state->name_ar }}</h1><p class="mt-2 text-sm text-slate-600">الرمز ثابت للحفاظ على المراجع. المدن: {{ $state->cities_count }} · الفروع: {{ $state->branches_count }}.</p></div>
@include('admin.geography.states._form', ['action' => route('admin.geography.states.update', $state), 'method' => 'PUT', 'submitLabel' => 'حفظ التعديلات'])
@endsection
