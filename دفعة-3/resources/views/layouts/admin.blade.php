<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة الإدارة | البريد الوطني السوداني')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="bg-[#071b3a] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex shrink-0 items-center gap-3">
                <span class="brand-mark">ب</span>
                <span><strong class="block text-sm">لوحة الإدارة</strong><small class="text-[10px] text-sky-200">البريد الوطني السوداني</small></span>
            </a>
            <div class="flex items-center gap-3 text-xs sm:gap-4 sm:text-sm">
                <span class="hidden text-slate-300 md:inline">{{ auth()->user()->name }}</span>
                <a href="{{ route('notifications.index') }}" class="rounded-lg border border-white/15 px-3 py-2 text-sky-100 transition hover:bg-white/10 hover:text-white">الإشعارات <span class="rounded-full bg-sky-600 px-2 py-0.5 text-[10px] text-white">{{ auth()->user()->unreadNotifications()->count() }}</span></a>
                <a href="{{ route('customer.dashboard') }}" class="rounded-lg border border-white/15 px-3 py-2 text-sky-100 transition hover:bg-white/10 hover:text-white">بوابة العميل</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-red-300/25 bg-red-400/10 px-3 py-2 font-bold text-red-100 transition hover:bg-red-400/20 hover:text-white">خروج</button>
                </form>
            </div>
        </div>
        <nav class="border-t border-white/10" aria-label="التنقل الرئيسي للإدارة">
            <div class="mx-auto overflow-x-auto px-5 lg:px-8">
                <div class="flex min-w-max items-center gap-2 py-2.5 text-sm">
                    <a href="{{ route('admin.dashboard') }}" @class(['rounded-lg px-3 py-2 font-bold transition', 'bg-white/15 text-white' => request()->routeIs('admin.dashboard'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard')]) @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>الرئيسية</a>
                    @if (auth()->user()->hasPermission('shipments.review'))
                        <a href="{{ route('admin.shipment-requests.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.shipment-requests.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.shipment-requests.*')]) @if (request()->routeIs('admin.shipment-requests.*')) aria-current="page" @endif>طلبات الشحن</a>
                    @endif
                    @if (auth()->user()->hasPermission('shipments.review') || auth()->user()->hasPermission('shipments.operations'))
                        <a href="{{ route('admin.shipments.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.shipments.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.shipments.*')]) @if (request()->routeIs('admin.shipments.*')) aria-current="page" @endif>الشحنات</a>
                        <a href="{{ route('admin.payment-reports.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.payment-reports.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.payment-reports.*')]) @if (request()->routeIs('admin.payment-reports.*')) aria-current="page" @endif>التقارير المالية</a>
                        <a href="{{ route('admin.reviews.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.reviews.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.reviews.*')]) @if (request()->routeIs('admin.reviews.*')) aria-current="page" @endif>تقييمات الشحنات</a>
                    @endif
                    @if (auth()->user()->hasPermission('shipments.operations'))
                        <a href="{{ route('admin.transfers.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.transfers.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.transfers.*')]) @if (request()->routeIs('admin.transfers.*')) aria-current="page" @endif>بيانات النقل</a>
                        <a href="{{ route('admin.delivery-tasks.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.delivery-tasks.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.delivery-tasks.*')]) @if (request()->routeIs('admin.delivery-tasks.*')) aria-current="page" @endif>مهام التوصيل</a>
                        <a href="{{ route('admin.operations-reports.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.operations-reports.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.operations-reports.*')]) @if (request()->routeIs('admin.operations-reports.*')) aria-current="page" @endif>التقارير التشغيلية</a>
                        <a href="{{ route('admin.branch-performance-reports.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.branch-performance-reports.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.branch-performance-reports.*')]) @if (request()->routeIs('admin.branch-performance-reports.*')) aria-current="page" @endif>أداء الفروع</a>
                    @endif
                    @if (auth()->user()->hasRole('super_admin') && auth()->user()->hasPermission('users.manage'))
                        <a href="{{ route('admin.users.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.users.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.users.*')]) @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>الموظفون</a>
                        <a href="{{ route('admin.roles.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.roles.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.roles.*')]) @if (request()->routeIs('admin.roles.*')) aria-current="page" @endif>الأدوار والصلاحيات</a>
                        <a href="{{ route('admin.system-status') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.system-status'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.system-status')]) @if (request()->routeIs('admin.system-status')) aria-current="page" @endif>حالة النظام</a>
                    @endif
                    @if (auth()->user()->hasRole('super_admin') && auth()->user()->hasPermission('pricing.manage'))
                        <a href="{{ route('admin.pricing-rules.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.pricing-rules.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.pricing-rules.*')]) @if (request()->routeIs('admin.pricing-rules.*')) aria-current="page" @endif>التسعير</a>
                    @endif
                    @if (auth()->user()->hasRole('super_admin') && auth()->user()->hasPermission('services.manage'))
                        <a href="{{ route('admin.service-types.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.service-types.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.service-types.*')]) @if (request()->routeIs('admin.service-types.*')) aria-current="page" @endif>أنواع الخدمات</a>
                    @endif
                    @if (auth()->user()->hasPermission('support.manage'))
                        <a href="{{ route('admin.support.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.support.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.support.*')]) @if (request()->routeIs('admin.support.*')) aria-current="page" @endif>الدعم والشكاوى</a>
                    @endif
                    @if (auth()->user()->hasPermission('audit.view'))
                        <a href="{{ route('admin.audit.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.audit.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.audit.*')]) @if (request()->routeIs('admin.audit.*')) aria-current="page" @endif>سجل التدقيق</a>
                    @endif
                    @if (auth()->user()->hasRole('super_admin') && auth()->user()->hasPermission('branches.manage'))
                        <a href="{{ route('admin.branches.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.branches.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.branches.*')]) @if (request()->routeIs('admin.branches.*')) aria-current="page" @endif>إدارة الفروع</a>
                        <a href="{{ route('admin.geography.states.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.geography.states.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.geography.states.*')]) @if (request()->routeIs('admin.geography.states.*')) aria-current="page" @endif>الولايات</a>
                        <a href="{{ route('admin.geography.cities.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.geography.cities.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.geography.cities.*')]) @if (request()->routeIs('admin.geography.cities.*')) aria-current="page" @endif>المدن</a>
                        <a href="{{ route('admin.branch-assignments.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.branch-assignments.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.branch-assignments.*')]) @if (request()->routeIs('admin.branch-assignments.*')) aria-current="page" @endif>تعيين الفروع</a>
                        <a href="{{ route('admin.sorting-centers.index') }}" @class(['rounded-lg px-3 py-2 transition', 'bg-white/15 font-bold text-white' => request()->routeIs('admin.sorting-centers.*'), 'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.sorting-centers.*')]) @if (request()->routeIs('admin.sorting-centers.*')) aria-current="page" @endif>مراكز الفرز</a>
                    @endif
                </div>
            </div>
        </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-5 py-10 lg:px-8">
        @if (session('success'))<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</body>
</html>
