@extends('layouts.admin')

@section('title', 'المؤشرات التشغيلية | لوحة الإدارة')

@section('content')
@php
    $user = auth()->user();
    $quickActions = [];

    if ($user->hasPermission('shipments.review')) {
        $quickActions[] = ['label' => 'مراجعة طلبات الشحن', 'description' => 'راجع الطلبات الجديدة وحدد الفروع لإصدار رقم التتبع.', 'route' => 'admin.shipment-requests.index', 'icon' => '01'];
    }

    if ($user->hasPermission('shipments.review') || $user->hasPermission('shipments.operations')) {
        $quickActions[] = ['label' => 'إدارة الشحنات', 'description' => 'ابحث عن الشحنات وتابع حالتها وسجل أحداثها.', 'route' => 'admin.shipments.index', 'icon' => '02'];
        $quickActions[] = ['label' => 'التقارير المالية', 'description' => 'راجع التحصيل والعكس المالي حسب الفترة والفرع.', 'route' => 'admin.payment-reports.index', 'icon' => '03'];
        $quickActions[] = ['label' => 'تقييمات الشحنات', 'description' => 'راجع تقييمات العملاء ودرجات رضاهم دون تعديل أو حذف التقييمات.', 'route' => 'admin.reviews.index', 'icon' => '18'];
    }

    if ($user->hasPermission('shipments.operations')) {
        $quickActions[] = ['label' => 'بيانات النقل', 'description' => 'أنشئ بيانات النقل وأدر الإرسال والاستلام بين الفروع.', 'route' => 'admin.transfers.index', 'icon' => '04'];
        $quickActions[] = ['label' => 'مهام التوصيل', 'description' => 'تابع إسناد المهام والمحاولات وإثباتات التسليم.', 'route' => 'admin.delivery-tasks.index', 'icon' => '05'];
        $quickActions[] = ['label' => 'التقارير التشغيلية', 'description' => 'تابع المهام المتأخرة ومحاولات التوصيل الفاشلة.', 'route' => 'admin.operations-reports.index', 'icon' => '06'];
        $quickActions[] = ['label' => 'أداء الفروع', 'description' => 'قارن مؤشرات المهام والتسليمات ضمن نطاق الفروع.', 'route' => 'admin.branch-performance-reports.index', 'icon' => '07'];
    }

    if ($user->hasRole('super_admin') && $user->hasPermission('users.manage')) {
        $quickActions[] = ['label' => 'إدارة الموظفين', 'description' => 'أدر حسابات الموظفين وتفعيلهم والفروع المعيّنة لهم.', 'route' => 'admin.users.index', 'icon' => '08'];
        $quickActions[] = ['label' => 'الأدوار والصلاحيات', 'description' => 'أنشئ الأدوار وحدد الصلاحيات المتاحة لكل دور.', 'route' => 'admin.roles.index', 'icon' => '09'];
        $quickActions[] = ['label' => 'حالة النظام', 'description' => 'افحص قاعدة البيانات والتخزين وحقول التشغيل والتركيب الداخلي المهم للإدارة.', 'route' => 'admin.system-status', 'icon' => '20'];
    }

    if ($user->hasRole('super_admin') && $user->hasPermission('branches.manage')) {
        $quickActions[] = ['label' => 'إدارة الفروع', 'description' => 'أدر بيانات الفروع الفعالة دون حذف سجلاتها التشغيلية.', 'route' => 'admin.branches.index', 'icon' => '10'];
        $quickActions[] = ['label' => 'تعيين الفروع', 'description' => 'حدد الفروع التي يستطيع كل موظف العمل ضمنها.', 'route' => 'admin.branch-assignments.index', 'icon' => '11'];
        $quickActions[] = ['label' => 'مراكز الفرز', 'description' => 'اربط الفروع بمراكز الفرز وحدد القدرات وحالة التشغيل دون حذف السجلات.', 'route' => 'admin.sorting-centers.index', 'icon' => '19'];
        $quickActions[] = ['label' => 'إدارة الولايات', 'description' => 'أدر الولايات النشطة ومراجع مصدر بياناتها دون حذف السجلات.', 'route' => 'admin.geography.states.index', 'icon' => '14'];
        $quickActions[] = ['label' => 'إدارة المدن', 'description' => 'أدر المدن واربطها بالولايات مع توضيح البيانات التجريبية.', 'route' => 'admin.geography.cities.index', 'icon' => '15'];
    }

    if ($user->hasRole('super_admin') && $user->hasPermission('pricing.manage')) {
        $quickActions[] = ['label' => 'قواعد التسعير', 'description' => 'أدر أسعار الخدمات حسب الوزن والمسار وفترة السريان.', 'route' => 'admin.pricing-rules.index', 'icon' => '12'];
    }

    if ($user->hasRole('super_admin') && $user->hasPermission('services.manage')) {
        $quickActions[] = ['label' => 'أنواع الخدمات', 'description' => 'أدر الخدمات المتاحة وحدود الوزن والمدة التقديرية.', 'route' => 'admin.service-types.index', 'icon' => '13'];
    }

    if ($user->hasPermission('support.manage')) {
        $quickActions[] = ['label' => 'الدعم والشكاوى', 'description' => 'راجع تذاكر العملاء، وأرسل الردود، وأسنّدها للموظفين وأغلقها رسمياً.', 'route' => 'admin.support.index', 'icon' => '16'];
    }

    if ($user->hasPermission('audit.view')) {
        $quickActions[] = ['label' => 'سجل التدقيق', 'description' => 'اعرض سجل العمليات والإجراءات الحساسة بترتيب زمني ومرجع قابلة للبحث.', 'route' => 'admin.audit.index', 'icon' => '17'];
    }
@endphp
<div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
    <div><span class="section-kicker">مساحة الإدارة</span><h1 class="section-title">مرحباً، {{ $user->name }}</h1><p class="mt-2 text-sm text-slate-600">من هنا يمكنك الوصول إلى الأقسام والمهام المسموح بها لحسابك.</p></div>
    <form method="GET" class="flex gap-2">
        <label class="sr-only" for="dashboard-period">فترة المؤشرات</label>
        <select class="form-input min-h-11 w-auto" id="dashboard-period" name="period"><option value="7" @selected($period === '7')>آخر 7 أيام</option><option value="30" @selected($period === '30')>آخر 30 يوماً</option><option value="90" @selected($period === '90')>آخر 90 يوماً</option><option value="all" @selected($period === 'all')>كل الفترة</option></select>
        <button class="rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-100" type="submit">تطبيق</button>
    </form>
</div>
<section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    @foreach ([['total_shipments', 'إجمالي الشحنات', 'text-[#071b3a]'], ['ready_for_dispatch', 'جاهزة للإرسال', 'text-amber-800'], ['in_transit', 'قيد النقل', 'text-sky-800'], ['delivered', 'تم التسليم', 'text-emerald-800'], ['active_transfers', 'بيانات نقل نشطة', 'text-violet-800']] as [$key, $label, $color])
        <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-3 text-3xl font-extrabold {{ $color }}">{{ $summary[$key] }}</p></div>
    @endforeach
</section>
<section class="mt-10">
    <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end"><div><span class="section-kicker">الوصول السريع</span><h2 class="mt-1 text-xl font-extrabold text-slate-900">أقسام ومسؤوليات الإدارة</h2></div><p class="text-xs text-slate-500">تظهر لك الأقسام المرتبطة بصلاحيات حسابك فقط.</p></div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($quickActions as $action)
            <a href="{{ route($action['route']) }}" class="group flex min-h-36 items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-300 hover:shadow-lg hover:shadow-slate-200/70">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-extrabold text-slate-700 transition group-hover:bg-[#071b3a] group-hover:text-white">{{ $action['icon'] }}</span>
                <span class="min-w-0 flex-1"><strong class="block text-sm font-extrabold text-slate-900">{{ $action['label'] }}</strong><span class="mt-2 block text-xs leading-6 text-slate-600">{{ $action['description'] }}</span><span class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-sky-800">فتح القسم <span aria-hidden="true">←</span></span></span>
            </a>
        @endforeach
    </div>
</section>
<section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white"><div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h2 class="form-heading">آخر الشحنات</h2>@if (auth()->user()->hasPermission('shipments.operations'))<a class="text-sm font-bold text-sky-700" href="{{ route('admin.transfers.index') }}">بيانات النقل</a>@endif</div>@if ($recentShipments->isEmpty())<div class="px-5 py-14 text-center text-sm text-slate-400">لا توجد شحنات ضمن نطاقك.</div>@else<div class="overflow-x-auto"><table class="w-full min-w-[700px] text-right text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="px-5 py-4">التتبع</th><th class="px-5 py-4">المسار</th><th class="px-5 py-4">الحالة</th><th class="px-5 py-4">التاريخ</th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($recentShipments as $shipment)<tr><td class="px-5 py-4 font-mono text-xs font-bold">{{ $shipment->tracking_number }}</td><td class="px-5 py-4">{{ $shipment->originBranch?->name_ar }} ← {{ $shipment->destinationBranch?->name_ar }}</td><td class="px-5 py-4 text-xs font-bold">{{ $shipment->current_status->value }}</td><td class="px-5 py-4 text-xs text-slate-400">{{ $shipment->created_at?->format('Y/m/d') }}</td></tr>@endforeach</tbody></table></div>@endif</section>
@endsection
