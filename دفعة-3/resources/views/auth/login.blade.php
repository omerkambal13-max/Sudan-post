@extends('layouts.auth')

@section('title', 'تسجيل الدخول | البريد الوطني السوداني')

@section('content')
<div class="form-panel">
    <div class="mb-8"><span class="section-kicker">مرحباً بعودتك</span><h1 class="section-title mt-2">تسجيل الدخول</h1><p class="mt-2 text-sm text-slate-500">ادخل إلى حسابك لمتابعة شحناتك.</p></div>
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf
        <div><label class="form-label" for="login">البريد الإلكتروني أو الهاتف</label><input class="form-input" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus></div>
        <div><label class="form-label" for="password">كلمة المرور</label><input class="form-input" id="password" name="password" type="password" autocomplete="current-password" required></div>
        <div class="text-left"><a class="text-sm font-bold text-sky-800 hover:text-sky-950" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input class="rounded border-slate-300 text-sky-700 focus:ring-sky-500" type="checkbox" name="remember" value="1" @checked(old('remember'))> تذكرني</label>
        <button class="min-h-12 w-full rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg transition hover:bg-[#083c6a]" type="submit">دخول إلى الحساب</button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-500">ليس لديك حساب؟ <a class="font-bold text-sky-700 hover:text-sky-900" href="{{ route('register') }}">أنشئ حساباً جديداً</a></p>
</div>
@endsection
