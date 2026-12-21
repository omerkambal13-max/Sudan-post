<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'بوابة العميل | البريد الوطني السوداني')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="bg-[#071b3a] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3">
                <span class="brand-mark">ب</span>
                <span><strong class="block text-sm">بوابة العميل</strong><small class="text-[10px] text-sky-200">البريد الوطني السوداني</small></span>
            </a>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden text-slate-300 sm:inline">{{ auth()->user()->name }}</span>
                <a href="{{ route('notifications.index') }}" class="text-sky-200 transition hover:text-white">الإشعارات <span class="rounded-full bg-sky-600 px-2 py-0.5 text-[10px] text-white">{{ auth()->user()->unreadNotifications()->count() }}</span></a>
                <a href="{{ route('customer.support.index') }}" class="text-sky-200 transition hover:text-white">الدعم</a>
                <a href="{{ route('tracking.show') }}" class="text-sky-200 transition hover:text-white">التتبع العام</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-xl border border-red-300/30 bg-red-400/10 px-3 py-2 text-xs font-bold text-red-100 transition hover:bg-red-400/20 hover:text-white">تسجيل الخروج</button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-5 py-10 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-bold">يرجى مراجعة البيانات المدخلة.</p>
                <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
