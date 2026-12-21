@extends('layouts.public')

@section('title', 'البريد الوطني السوداني | شحنك بأمان')

@section('content')
<main>
    <section class="hero-shell overflow-hidden">
        <div class="mx-auto flex max-w-7xl items-center px-5 py-16 lg:px-8 lg:py-24">
            <div class="relative z-[1] max-w-2xl lg:ml-auto">
                <span class="eyebrow"><span class="h-2 w-2 rounded-full bg-amber-400"></span> خدمات بريدية موثوقة</span>
                <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.25] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    شحناتك تتحرك، <span class="text-sky-300">وأنت مطمئن.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-slate-100 sm:text-lg" style="color: white">
                    منصة رقمية موحدة لإرسال الشحنات ومتابعتها عبر شبكة البريد، بوضوح في كل خطوة وأمان في كل عملية.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('customer.dashboard') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-sky-400 px-6 text-sm font-extrabold text-[#071b3a] transition hover:bg-sky-300">الانتقال إلى حسابي</a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-sky-400 px-6 text-sm font-extrabold text-[#071b3a] transition hover:bg-sky-300">أنشئ حسابك وابدأ الشحن</a>
                        <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/20 px-6 text-sm font-bold text-white transition hover:bg-white/10">لديك حساب؟ سجل الدخول</a>
                    @endauth
                </div>
                <div id="tracking-form" class="mt-9 max-w-xl rounded-2xl border border-white/10 bg-white p-2 shadow-2xl shadow-slate-950/20">
                    <form action="{{ route('tracking.show') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">
                        <label for="hero-tracking-number" class="sr-only">رقم التتبع</label>
                        <input id="hero-tracking-number" name="tracking_number" type="text" inputmode="latin" placeholder="أدخل رقم التتبع" class="min-h-12 flex-1 rounded-xl border-0 bg-slate-50 px-4 text-sm text-slate-900 outline-none ring-0 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-sky-500" required>
                        <button class="min-h-12 rounded-xl bg-[#0b4f8a] px-7 text-sm font-bold text-white transition hover:bg-[#083c6a] focus:outline-none focus:ring-4 focus:ring-sky-200" type="submit">تتبع الشحنة</button>
                    </form>
                </div>
                <p class="mt-3 text-xs text-slate-200">أدخل رقم التتبع كما يظهر في إيصال الشحن.</p>
            </div>
        </div>
    </section>

    <section id="services" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div><span class="section-kicker">خدماتنا</span><h2 class="section-title">كل ما تحتاجه لشحنتك</h2></div>
            <p class="max-w-md text-sm leading-7 text-slate-500">حلول عملية مصممة لتمنحك تجربة بريدية واضحة من إنشاء الشحنة حتى الوصول.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            <article class="service-card"><span class="service-icon">↗</span><h3>إرسال آمن</h3><p>سجّل شحنتك واحصل على رقم تتبع فريد لمتابعة مسارها.</p></article>
            <article class="service-card"><span class="service-icon">⌁</span><h3>تتبع واضح</h3><p>اعرف آخر حالة لشحنتك من خلال سجل زمني مبسط وآمن.</p></article>
            <article class="service-card"><span class="service-icon">✓</span><h3>تسليم موثق</h3><p>إثبات تسليم يحفظ حقوق المرسل والمستلم في كل عملية.</p></article>
        </div>
    </section>

    <section id="how-it-works" class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
            <div class="max-w-2xl"><span class="section-kicker">كيف تبدأ؟</span><h2 class="section-title">رحلة بريدية واضحة من البداية إلى التسليم</h2><p class="mt-4 text-sm leading-7 text-slate-700">أنشئ حساباً مجانياً لإدارة طلباتك، ثم اترك لنا متابعة التفاصيل التشغيلية خطوة بخطوة.</p></div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <article class="relative rounded-2xl border border-slate-200 bg-slate-50 p-6"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#071b3a] text-sm font-extrabold text-white">01</span><h3 class="mt-5 text-lg font-bold text-slate-900">أنشئ حسابك</h3><p class="mt-2 text-sm leading-7 text-slate-700">سجّل بياناتك مرة واحدة للوصول إلى لوحة العميل وطلب شحنة جديدة.</p></article>
                <article class="relative rounded-2xl border border-slate-200 bg-slate-50 p-6"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#071b3a] text-sm font-extrabold text-white">02</span><h3 class="mt-5 text-lg font-bold text-slate-900">أرسل طلب الشحن</h3><p class="mt-2 text-sm leading-7 text-slate-700">أدخل بيانات المرسل والمستلم ومحتويات الشحنة ليتم مراجعتها واعتمادها.</p></article>
                <article class="relative rounded-2xl border border-slate-200 bg-slate-50 p-6"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#071b3a] text-sm font-extrabold text-white">03</span><h3 class="mt-5 text-lg font-bold text-slate-900">تابع حتى التسليم</h3><p class="mt-2 text-sm leading-7 text-slate-700">استخدم رقم التتبع لمعرفة الحالة، واحتفظ بسجل واضح لكل تحديث.</p></article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
        <div class="overflow-hidden rounded-[2rem] bg-[#0b2a57] px-6 py-10 text-center shadow-xl shadow-slate-200 sm:px-12">
            <span class="eyebrow">حسابك بين يديك</span>
            <h2 class="mt-5 text-2xl font-extrabold text-white sm:text-3xl">جاهز لإرسال شحنتك الأولى؟</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-100">أنشئ حساباً مجانياً لإدارة طلبات الشحن والدعم ومتابعة كل شحنة من مكان واحد.</p>
            <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('customer.shipments.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-sky-400 px-6 text-sm font-extrabold text-[#071b3a] transition hover:bg-sky-300">إنشاء طلب شحن</a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-sky-400 px-6 text-sm font-extrabold text-[#071b3a] transition hover:bg-sky-300">إنشاء حساب جديد</a>
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-white/20 px-6 text-sm font-bold text-white transition hover:bg-white/10">تسجيل الدخول</a>
                @endauth
            </div>
        </div>
    </section>
</main>
@endsection
