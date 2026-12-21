@extends('layouts.auth')

@section('title', 'إنشاء حساب | البريد الوطني السوداني')

@section('content')
<div class="form-panel">
    <div class="mb-8"><span class="section-kicker">ابدأ رحلتك</span><h1 class="section-title mt-2">إنشاء حساب</h1><p class="mt-2 text-sm text-slate-500">أنشئ حساب عميل لإدارة طلباتك وشحناتك.</p></div>
    <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
        @csrf
        <div><label class="form-label" for="name">الاسم الكامل</label><input class="form-input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
        <div><label class="form-label" for="phone">رقم الهاتف</label><input class="form-input" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required></div>
        <div><label class="form-label" for="email">البريد الإلكتروني <span class="font-normal text-slate-400">(اختياري)</span></label><input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"></div>
        <div class="grid gap-5 sm:grid-cols-2"><div><label class="form-label" for="password">كلمة المرور</label><input class="form-input" id="password" name="password" type="password" autocomplete="new-password" required></div><div><label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label><input class="form-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div></div>
        <button class="min-h-12 w-full rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg transition hover:bg-[#083c6a]" type="submit">إنشاء الحساب</button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-500">لديك حساب؟ <a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('login') }}">سجل الدخول</a></p>
</div>
@endsection
