@extends('layouts.admin')

@section('title', 'تعديل فرع | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-4xl"><a href="{{ route('admin.branches.index') }}" class="text-sm font-bold text-sky-800">العودة إلى إدارة الفروع</a><section class="form-panel mt-5"><span class="section-kicker">الشبكة البريدية</span><h1 class="section-title">تعديل بيانات الفرع</h1><p class="mt-2 text-sm leading-6 text-slate-600">يمكن تعطيل الفرع دون حذف تاريخه أو إسناداته الحالية.</p>@include('admin.branches._form', ['action' => route('admin.branches.update', $branch), 'method' => 'PUT', 'submitLabel' => 'حفظ التعديلات'])</section></div>
@endsection
