<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'الحساب | البريد الوطني السوداني')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="grid min-h-screen lg:grid-cols-[.9fr_1.1fr]">
        <aside class="hidden bg-[#071b3a] p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="brand-mark">ب</span>
                <span><strong class="block text-sm">البريد الوطني</strong><small class="text-[10px] text-sky-200">جمهورية السودان</small></span>
            </a>
            <div>
                <span class="eyebrow"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> منصة آمنة وموثوقة</span>
                <h1 class="mt-6 text-4xl font-extrabold leading-tight">أدر شحناتك<br><span class="text-sky-300">بكل سهولة.</span></h1>
                <p class="mt-5 max-w-sm text-sm leading-8 text-slate-300">أنشئ طلباتك، تابع شحناتك، وتواصل مع فريق الدعم من مكان واحد.</p>
            </div>
            <p class="text-xs text-slate-400">منصة رقمية تجريبية قابلة للتوسع</p>
        </aside>
        <main class="flex items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <span class="brand-mark">ب</span><strong class="text-sm text-[#071b3a]">البريد الوطني السوداني</strong>
                </a>
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-900">{{ session('status') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
