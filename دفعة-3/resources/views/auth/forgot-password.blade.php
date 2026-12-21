@extends('layouts.auth')

@section('title', 'استعادة كلمة المرور | البريد الوطني السوداني')

@section('content')
<div class="form-panel">
    <div class="mb-8"><span class="section-kicker">استعادة الحساب</span><h1 class="section-title mt-2">نسيت كلمة المرور؟</h1><p class="mt-3 text-sm leading-7 text-slate-600">أدخل البريد الإلكتروني المرتبط بحسابك. إذا كان مسجلاً لدينا، سنرسل إليه رابطاً صالحاً لمدة محدودة لإعادة تعيين كلمة المرور.</p></div>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div><label class="form-label" for="email">البريد الإلكتروني</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
        <button class="min-h-12 w-full rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg transition hover:bg-[#083c6a]" type="submit">إرسال رابط الاستعادة</button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-600"><a class="font-bold text-sky-800 hover:text-sky-950" href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></p>
</div>
@endsection
