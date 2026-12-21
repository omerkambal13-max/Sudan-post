@extends('layouts.admin')

@section('title', 'إضافة ولاية | لوحة الإدارة')

@section('content')
<div><span class="section-kicker">البيانات الجغرافية</span><h1 class="section-title">إضافة ولاية</h1><p class="mt-2 text-sm text-slate-600">أدخل بيانات العينة مع وسمها كتجريبية، أو أرفق مرجع المصدر عند إدخال بيانات موثقة.</p></div>
@include('admin.geography.states._form', ['state' => null, 'action' => route('admin.geography.states.store'), 'method' => 'POST', 'submitLabel' => 'حفظ الولاية'])
@endsection
