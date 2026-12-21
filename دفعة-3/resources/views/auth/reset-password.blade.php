@extends('layouts.auth')

@section('title', 'تعيين كلمة مرور جديدة | البريد الوطني السوداني')

@section('content')
<div class="form-panel">
    <div class="mb-8"><span class="section-kicker">استعادة الحساب</span><h1 class="section-title mt-2">تعيين كلمة مرور جديدة</h1><p class="mt-3 text-sm leading-7 text-slate-600">اختر كلمة مرور جديدة. رابط الاستعادة مؤقت ويستخدم مرة واحدة.</p></div>
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div><label class="form-label" for="email">البريد الإلكتروني</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required></div>
        <div><label class="form-label" for="password">كلمة المرور الجديدة</label><input class="form-input" id="password" name="password" type="password" autocomplete="new-password" required></div>
        <div><label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label><input class="form-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="min-h-12 w-full rounded-xl bg-[#0b4f8a] px-5 text-sm font-bold text-white shadow-lg transition hover:bg-[#083c6a]" type="submit">حفظ كلمة المرور الجديدة</button>
    </form>
</div>
@endsection
