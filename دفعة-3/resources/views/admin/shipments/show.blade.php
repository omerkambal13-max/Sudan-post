@extends('layouts.admin')

@section('title', 'تفاصيل الشحنة | لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-5xl"><a href="{{ route('admin.shipments.index') }}" class="text-sm font-bold text-sky-700">← العودة للشحنات</a><div class="mt-5 flex flex-col justify-between gap-4 rounded-2xl bg-[#071b3a] p-6 text-white sm:flex-row sm:items-start"><div><p class="font-mono text-xs text-sky-200">{{ $shipment->tracking_number }}</p><h1 class="mt-2 text-xl font-extrabold">تفاصيل الشحنة</h1><p class="mt-2 text-xs text-slate-300">{{ $shipment->originBranch?->name_ar }} ← {{ $shipment->destinationBranch?->name_ar }}</p></div><span class="status-pill">{{ $statusLabel }}</span></div>
<section class="form-panel mt-6"><h2 class="form-heading">إجراءات الفرع</h2><div class="mt-5 grid gap-4 md:grid-cols-3">@if ($shipment->current_status === \App\Enums\ShipmentStatus::Accepted)<form method="POST" action="{{ route('admin.shipments.receive-at-origin', $shipment) }}" class="space-y-3">@csrf<textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات الاستلام"></textarea><button class="min-h-11 w-full rounded-xl bg-sky-700 px-4 text-sm font-bold text-white" type="submit">تسجيل الاستلام</button></form>@elseif ($shipment->current_status === \App\Enums\ShipmentStatus::ReceivedAtOrigin)<form method="POST" action="{{ route('admin.shipments.start-sorting', $shipment) }}" class="space-y-3">@csrf<textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات الفرز"></textarea><button class="min-h-11 w-full rounded-xl bg-sky-700 px-4 text-sm font-bold text-white" type="submit">بدء الفرز</button></form>@elseif ($shipment->current_status === \App\Enums\ShipmentStatus::Sorting)<form method="POST" action="{{ route('admin.shipments.ready-for-dispatch', $shipment) }}" class="space-y-3">@csrf<textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات التجهيز"></textarea><button class="min-h-11 w-full rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white" type="submit">تجهيز للإرسال</button></form>@elseif ($shipment->current_status === \App\Enums\ShipmentStatus::InTransit)<form method="POST" action="{{ route('admin.shipments.arrive-at-destination', $shipment) }}" class="space-y-3">@csrf<textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات الوصول"></textarea><button class="min-h-11 w-full rounded-xl bg-sky-700 px-4 text-sm font-bold text-white" type="submit">تسجيل الوصول</button></form>@elseif ($shipment->current_status === \App\Enums\ShipmentStatus::ArrivedAtDestination)<form method="POST" action="{{ route('admin.shipments.ready-for-delivery', $shipment) }}" class="space-y-3">@csrf<textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات التجهيز للتوصيل"></textarea><button class="min-h-11 w-full rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white" type="submit">تجهيز للتوصيل</button></form>@elseif ($shipment->current_status === \App\Enums\ShipmentStatus::ReadyForDelivery && $shipment->deliveryTasks->isEmpty())<form method="POST" action="{{ route('admin.shipments.delivery-task.store', $shipment) }}" class="space-y-3">@csrf<select class="form-input" name="assigned_to" required><option value="">اختر موظف التوصيل</option>@foreach ($drivers as $driver)<option value="{{ $driver->id }}">{{ $driver->name }}</option>@endforeach</select><input class="form-input" name="scheduled_at" type="datetime-local"><input class="form-input" name="cod_amount" type="number" min="0" step="0.01" placeholder="مبلغ التحصيل عند التسليم"><textarea class="form-input min-h-20" name="notes" placeholder="ملاحظات المهمة"></textarea><button class="min-h-11 w-full rounded-xl bg-violet-700 px-4 text-sm font-bold text-white" type="submit">تعيين مهمة التوصيل</button></form>@else<p class="text-sm text-slate-500">لا توجد إجراءات فرعية متاحة للحالة الحالية.</p>@endif</div></section>
<section class="form-panel mt-6"><h2 class="form-heading">سجل التتبع</h2>@if ($shipment->trackingEvents->isEmpty())<p class="mt-6 text-sm text-slate-400">لا توجد أحداث تتبع مسجلة.</p>@else<div class="timeline mt-6">@foreach ($shipment->trackingEvents as $event)<div class="timeline-item"><span class="timeline-dot"></span><p class="text-sm font-bold">{{ $event->status?->name_ar ?? $event->status?->code }}</p><p class="mt-1 text-xs text-slate-500">{{ $event->branch?->name_ar ?? '—' }} · {{ $event->occurred_at?->format('Y/m/d H:i') }}</p><p class="mt-2 text-sm text-slate-600">{{ $event->event_description }}</p></div>@endforeach</div>@endif</section></div>
<section class="form-panel mt-6"><div class="flex items-center justify-between"><h2 class="form-heading">الدفعات والتحصيل</h2><span class="text-xs font-bold {{ $shipment->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $shipment->payment_status === 'paid' ? 'مدفوعة' : 'غير مدفوعة' }}</span></div>@if ($shipment->payments->isEmpty())<p class="mt-5 text-sm text-slate-400">لا توجد دفعات مسجلة.</p>@else<div class="mt-4 divide-y divide-slate-100">@foreach ($shipment->payments as $payment)<div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center"><div><p class="font-mono text-xs font-bold">{{ $payment->receipt_number }}</p><p class="mt-1 text-sm">{{ $payment->amount }} {{ $payment->currency_code }} · {{ $payment->status === 'reversed' ? 'معكوسة' : ($payment->status === 'reversal' ? 'قيد العكس' : 'مُحصّلة') }}</p><small class="text-xs text-slate-400">{{ $payment->collectedBy?->name }} · {{ $payment->collected_at?->format('Y/m/d H:i') }}</small></div>@if ($payment->status === 'collected')<form method="POST" action="{{ route('admin.payments.reverse', $payment) }}" class="flex gap-2">@csrf<input class="form-input min-h-10" name="reason" placeholder="سبب العكس" required><button class="rounded-xl border border-red-200 px-3 text-xs font-bold text-red-700" type="submit">عكس الدفعة</button></form>@endif</div>@endforeach</div>@endif @if ($shipment->payment_status !== 'paid')<form method="POST" action="{{ route('admin.shipments.payments.cash', $shipment) }}" class="mt-5 grid gap-3 border-t border-slate-100 pt-5 sm:grid-cols-[1fr_1.5fr_auto]">@csrf<input class="form-input" name="amount" type="number" min="0.01" step="0.01" value="{{ $shipment->total_amount }}" placeholder="المبلغ"><input class="form-input" name="notes" placeholder="ملاحظات التحصيل"><button class="rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white" type="submit">تحصيل نقدي</button></form>@endif</section></div>
<section class="form-panel mt-6">
    <h2 class="form-heading">مستندات الشحنة</h2>
    <div class="mt-5 grid gap-6 lg:grid-cols-[1fr_320px]">
        <div>
            @if ($shipment->documents->isEmpty())
                <p class="rounded-xl bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">لا توجد مستندات مرفوعة للشحنة.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($shipment->documents as $document)
                        <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center">
                            <div>
                                <strong class="block text-sm">{{ $document->original_name }}</strong>
                                <span class="mt-1 block text-xs text-slate-500">{{ $document->document_type }} · {{ $document->uploader?->name ?: 'مستخدم النظام' }} · {{ $document->created_at?->format('Y/m/d H:i') }}</span>
                            </div>
                            <a href="{{ route('admin.shipments.documents.download', [$shipment, $document]) }}" class="min-h-10 inline-flex items-center justify-center rounded-xl border border-sky-200 px-4 text-xs font-bold text-sky-800">تنزيل</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @if (auth()->user()->hasPermission('shipments.operations'))
            <form method="POST" action="{{ route('admin.shipments.documents.store', $shipment) }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 p-4">
                @csrf
                <label class="form-label" for="admin-document-type">نوع المستند</label>
                <select class="form-input mt-2" id="admin-document-type" name="document_type" required>
                    <option value="">اختر النوع</option>
                    @foreach (['shipping_label' => 'بطاقة الشحن', 'invoice' => 'فاتورة', 'customs' => 'مستند جمركي', 'identity' => 'هوية', 'delivery_proof' => 'إثبات التسليم', 'supporting' => 'مستند داعم', 'other' => 'أخرى'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('document_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label class="form-label mt-4" for="admin-document">الملف</label>
                <input class="form-input mt-2" id="admin-document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                <p class="mt-2 text-xs leading-6 text-slate-500">PDF أو JPG أو PNG، بحد أقصى 10 ميجابايت.</p>
                <button class="mt-4 min-h-11 w-full rounded-xl bg-[#071b3a] text-sm font-bold text-white" type="submit">رفع المستند</button>
            </form>
        @endif
    </div>
</section>
@endsection
