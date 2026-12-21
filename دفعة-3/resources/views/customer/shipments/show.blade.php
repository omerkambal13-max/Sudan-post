@extends('layouts.customer')

@section('title', 'تفاصيل طلب الشحن | البريد الوطني السوداني')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-sky-700">← العودة للوحة العميل</a>
    <div class="mt-5 rounded-3xl bg-[#071b3a] p-7 text-white">
        <p class="text-xs text-sky-200">طلب الشحن</p>
        <h1 class="mt-2 text-xl font-extrabold">{{ $shipmentRequest->public_id }}</h1>
        <p class="mt-2 text-sm text-slate-200">{{ $shipmentRequest->shipment?->tracking_number ? 'رقم التتبع: ' . $shipmentRequest->shipment->tracking_number : 'بانتظار مراجعة موظف الفرع' }}</p>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <span class="status-pill">{{ $shipmentStatusLabel }}</span>
            @if ($shipmentRequest->shipment)
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs text-sky-100">{{ $shipmentRequest->originBranch?->name_ar }} ← {{ $shipmentRequest->destinationBranch?->name_ar }}</span>
            @endif
        </div>
    </div>
    @if ($shipmentRequest->shipment)
        <section class="form-panel mt-6">
            <h2 class="form-heading">حالة الشحنة وسجل التتبع</h2>
            @if ($shipmentRequest->shipment->trackingEvents->isEmpty())
                <p class="mt-5 rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">لم تُسجل أحداث تتبع بعد.</p>
            @else
                <ol class="timeline mt-6">
                    @foreach ($shipmentRequest->shipment->trackingEvents as $event)
                        <li class="timeline-item">
                            <span class="timeline-dot"></span>
                            <div class="flex flex-col justify-between gap-2 sm:flex-row">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800">{{ $event->status?->name_ar ?? 'تحديث حالة' }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $event->event_description ?: 'تم تحديث حالة الشحنة' }}{{ $event->branch ? ' · ' . $event->branch->name_ar : '' }}</p>
                                </div>
                                <time class="text-xs text-slate-400">{{ $event->occurred_at?->timezone('Africa/Khartoum')->format('Y/m/d - H:i') }}</time>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
        <section class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5"><h2 class="font-extrabold text-emerald-950">السعر المعتمد</h2><div class="mt-4 grid gap-3 text-sm sm:grid-cols-3"><p class="text-emerald-900">الرسم الأساسي <strong class="block mt-1 text-lg">{{ number_format((float) $shipmentRequest->shipment->base_fee, 2) }} {{ $shipmentRequest->shipment->currency_code }}</strong></p><p class="text-emerald-900">الوزن الإضافي <strong class="block mt-1 text-lg">{{ number_format((float) $shipmentRequest->shipment->extra_fee, 2) }} {{ $shipmentRequest->shipment->currency_code }}</strong></p><p class="text-emerald-950">الإجمالي <strong class="block mt-1 text-lg">{{ number_format((float) $shipmentRequest->shipment->total_amount, 2) }} {{ $shipmentRequest->shipment->currency_code }}</strong></p></div></section>
    @endif
    <div class="mt-6 grid gap-5 sm:grid-cols-2"><div class="form-panel"><h2 class="form-heading">المرسل</h2><p class="mt-4 text-sm text-slate-700">{{ $shipmentRequest->sender_name }}</p><p class="mt-1 text-sm text-slate-600">{{ $shipmentRequest->sender_phone }}</p><p class="mt-1 text-sm text-slate-600">{{ $shipmentRequest->sender_address }}</p></div><div class="form-panel"><h2 class="form-heading">المستلم</h2><p class="mt-4 text-sm text-slate-700">{{ $shipmentRequest->receiver_name }}</p><p class="mt-1 text-sm text-slate-600">{{ $shipmentRequest->receiver_phone }}</p><p class="mt-1 text-sm text-slate-600">{{ $shipmentRequest->receiver_address }}</p></div></div>
@if ($shipmentRequest->shipment)
    <section class="form-panel mt-6">
        <h2 class="form-heading">مستندات الشحنة</h2>
        <div class="mt-5 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div>
                @if ($shipmentRequest->shipment->documents->isEmpty())
                    <p class="rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">لا توجد مستندات مرفوعة بعد.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($shipmentRequest->shipment->documents as $document)
                            <div class="flex items-center justify-between gap-3 py-4">
                                <div><strong class="block text-sm">{{ $document->original_name }}</strong><span class="mt-1 block text-xs text-slate-500">{{ $document->document_type }} · {{ $document->created_at?->format('Y/m/d H:i') }}</span></div>
                                <a class="min-h-10 inline-flex items-center justify-center rounded-xl border border-sky-200 px-4 text-xs font-bold text-sky-800" href="{{ route('customer.shipments.documents.download', [$shipmentRequest, $document]) }}">تنزيل</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <form method="POST" action="{{ route('customer.shipments.documents.store', $shipmentRequest) }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 p-4">
                @csrf
                <label class="form-label" for="customer-document-type">نوع المستند</label>
                <select class="form-input mt-2" id="customer-document-type" name="document_type" required>
                    <option value="">اختر النوع</option>
                    @foreach (['invoice' => 'فاتورة', 'customs' => 'مستند جمركي', 'identity' => 'هوية', 'supporting' => 'مستند داعم', 'other' => 'أخرى'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('document_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label class="form-label mt-4" for="customer-document">الملف</label>
                <input class="form-input mt-2" id="customer-document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                <p class="mt-2 text-xs leading-6 text-slate-500">PDF أو JPG أو PNG، بحد أقصى 10 ميجابايت.</p>
                <button class="mt-4 min-h-11 w-full rounded-xl bg-[#071b3a] text-sm font-bold text-white" type="submit">رفع المستند</button>
            </form>
        </div>
    </section>
@endif
@if ($shipmentRequest->shipment)
    @if ($shipmentRequest->shipment->review)
        <section class="form-panel mt-6">
            <h2 class="form-heading">تقييمك للشحنة</h2>
            <p class="mt-4 text-xl font-extrabold text-amber-600">{{ $shipmentRequest->shipment->review->rating }} / 5 نجوم</p>
            @if ($shipmentRequest->shipment->review->comment)
                <p class="mt-3 whitespace-pre-wrap text-sm leading-7 text-slate-700">{{ $shipmentRequest->shipment->review->comment }}</p>
            @endif
            <p class="mt-4 text-xs text-slate-500">تم إرسال التقييم نهائياً ولا يمكن تعديله.</p>
        </section>
    @elseif ($shipmentRequest->shipment->current_status === \App\Enums\ShipmentStatus::Delivered)
        <section class="form-panel mt-6">
            <h2 class="form-heading">تقييم تجربة التسليم</h2>
            <p class="mt-2 text-sm text-slate-600">النجوم والتعليق نهائيان ولا يمكن تعديلهما بعد الإرسال.</p>
            <form method="POST" action="{{ route('customer.shipments.review', $shipmentRequest) }}" class="mt-5 space-y-4">
                @csrf
                <fieldset>
                    <legend class="form-label">التقييم</legend>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @for ($star = 1; $star <= 5; $star++)
                            <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-700">
                                <input type="radio" name="rating" value="{{ $star }}" @checked((int) old('rating') === $star) required>
                                {{ $star }} نجوم
                            </label>
                        @endfor
                    </div>
                </fieldset>
                <div>
                    <label class="form-label" for="review-comment">تعليق اختياري</label>
                    <textarea class="form-input min-h-28" id="review-comment" name="comment" maxlength="2000">{{ old('comment') }}</textarea>
                </div>
                <button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white" type="submit">إرسال التقييم النهائي</button>
            </form>
        </section>
    @endif
@endif
</div>
@endsection
