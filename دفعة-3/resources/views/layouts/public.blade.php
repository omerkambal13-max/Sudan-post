<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="منصة البريد الوطني السوداني الرقمية لخدمات البريد والشحن والتتبع">
    <title>@yield('title', 'البريد الوطني السوداني')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="relative z-10 border-b border-white/10 bg-[#071b3a] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="العودة إلى الرئيسية">
                <span class="brand-mark">ب</span>
                <span>
                    <span class="block text-sm font-bold tracking-wide">البريد الوطني</span>
                    <span class="block text-[10px] font-medium text-sky-200">جمهورية السودان</span>
                </span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-200 md:flex" aria-label="التنقل الرئيسي">
                <a class="transition hover:text-white" href="{{ url('/') }}">الرئيسية</a>
                <a class="transition hover:text-white" href="{{ route('tracking.show') }}">تتبع شحنتك</a>
                <a class="transition hover:text-white" href="#services">الخدمات</a>
                <a class="transition hover:text-white" href="#contact">تواصل معنا</a>
            </nav>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="hidden rounded-xl border border-sky-300/30 bg-sky-300/10 px-4 py-2 text-xs font-bold text-sky-100 transition hover:bg-sky-300/20 sm:inline-flex">حسابي</a>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-xl px-3 py-2 text-xs font-bold text-slate-200 transition hover:text-white sm:inline-flex">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-sky-400 px-4 py-2 text-xs font-extrabold text-[#071b3a] transition hover:bg-sky-300">إنشاء حساب</a>
                @endauth
                <a href="#tracking-form" class="rounded-xl border border-sky-300/30 bg-sky-300/10 px-4 py-2 text-xs font-bold text-sky-100 transition hover:bg-sky-300/20">ابدأ التتبع</a>
            </div>
        </div>
    </header>

    @yield('content')

    <footer id="contact" class="bg-[#071b3a] text-slate-300">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 text-sm md:flex-row md:items-center md:justify-between lg:px-8">
            <div>
                <p class="font-bold text-white">البريد الوطني السوداني</p>
                <p class="mt-1 text-xs text-slate-400">منصة رقمية تجريبية قابلة للتوسع لخدمات البريد والشحن.</p>
            </div>
            <p class="text-xs text-slate-400">جميع الحقوق محفوظة &copy; {{ now()->year }}</p>
        </div>
    </footer>
</body>
</html>
