@extends('layouts.public')

@section('title', 'تتبع الشحنة | البريد الوطني السوداني')

@section('content')
<main class="mx-auto min-h-[calc(100vh-150px)] max-w-7xl px-5 py-12 lg:px-8">
    <div class="mx-auto max-w-4xl">
        <div class="mb-8">
            <span class="section-kicker">التتبع العام</span>
            <h1 class="section-title mt-2">تابع شحنتك خطوة بخطوة</h1>
            <p class="mt-3 text-sm leading-7 text-slate-500">نُظهر المعلومات التشغيلية العامة فقط حفاظاً على خصوصية جميع الأطراف.</p>
        </div>
        <form action="{{ route('tracking.show') }}" method="GET" class="mb-8 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:flex sm:gap-3">
            <label for="tracking-number" class="sr-only">رقم التتبع</label>
            <input id="tracking-number" name="tracking_number" value="{{ $trackingNumber }}" placeholder="مثال: SD261104ABC12345" class="min-h-12 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-100" required>
            <button type="submit" class="mt-2 min-h-12 rounded-xl bg-[#0b4f8a] px-7 text-sm font-bold text-white transition hover:bg-[#083c6a] sm:mt-0">بحث عن الشحنة</button>
        </form>

        @if ($trackingNumber !== '' && ! $shipment)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800" role="alert">
                لم نعثر على شحنة بهذا الرقم. تحقق من الرقم وحاول مرة أخرى.
            </div>
        @endif

        @if ($shipment)
            @php($status = $shipment->current_status?->value ?? (string) $shipment->current_status)
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-[#071b3a] px-6 py-7 text-white sm:px-8">
                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
                        <div><p class="text-xs text-sky-200">رقم التتبع</p><p class="mt-2 text-2xl font-extrabold tracking-wider">{{ $shipment->tracking_number }}</p></div>
                        <span class="status-pill">{{ $statusLabel ?: 'حالة محدثة' }}</span>
                    </div>
                </div>
                <div class="grid gap-4 border-b border-slate-100 p-6 sm:grid-cols-2 sm:p-8">
                    <div class="info-tile"><span>الفرع المصدر</span><strong>{{ $shipment->originBranch?->name_ar ?? 'غير محدد' }}</strong></div>
                    <div class="info-tile"><span>الفرع المستهدف</span><strong>{{ $shipment->destinationBranch?->name_ar ?? 'غير محدد' }}</strong></div>
                </div>
                <div class="p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-slate-900">سجل التتبع</h2>
                    @if ($shipment->trackingEvents->isEmpty())
                        <p class="mt-6 rounded-xl bg-slate-50 p-5 text-sm text-slate-500">لم تُسجل أحداث تتبع بعد.</p>
                    @else
                        <ol class="timeline mt-7">
                            @foreach ($shipment->trackingEvents as $event)
                                <li class="timeline-item">
                                    <span class="timeline-dot"></span>
                                    <div class="flex flex-col justify-between gap-2 sm:flex-row">
                                        <div><h3 class="font-bold text-slate-800">{{ $event->status?->name_ar ?? 'تحديث حالة' }}</h3><p class="mt-1 text-sm text-slate-500">{{ $event->event_description ?: 'تم تحديث حالة الشحنة' }}{{ $event->branch ? ' · ' . $event->branch->name_ar : '' }}</p></div>
                                        <time class="text-xs font-medium text-slate-400" datetime="{{ $event->occurred_at?->toIso8601String() }}">{{ $event->occurred_at?->timezone('Africa/Khartoum')->format('Y/m/d - H:i') }}</time>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </section>
        @endif
    </div>
</main>
@endsection
