@extends('layouts.customer')

@section('title', 'فتح تذكرة دعم | البريد الوطني السوداني')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-8"><a href="{{ route('customer.support.index') }}" class="text-sm font-bold text-sky-700">← العودة للدعم</a><h1 class="section-title mt-4">فتح تذكرة دعم</h1><p class="mt-2 text-sm text-slate-500">اكتب تفاصيل استفسارك وسيقوم فريق الدعم بالرد عليك.</p></div>
    <form method="POST" action="{{ route('customer.support.store') }}" class="form-panel space-y-5">
        @csrf
        <div><label class="form-label" for="subject">موضوع التذكرة</label><input class="form-input" id="subject" name="subject" value="{{ old('subject') }}" required></div>
        <div class="grid gap-5 sm:grid-cols-2"><div><label class="form-label" for="category">التصنيف</label><select class="form-input" id="category" name="category" required><option value="general">استفسار عام</option><option value="delivery">التوصيل</option><option value="shipment">الشحنات</option><option value="payment">المدفوعات</option></select></div><div><label class="form-label" for="priority">الأولوية</label><select class="form-input" id="priority" name="priority"><option value="normal">عادية</option><option value="high">عالية</option><option value="urgent">عاجلة</option></select></div></div>
        <div><label class="form-label" for="message">تفاصيل الاستفسار</label><textarea class="form-input min-h-36" id="message" name="message" required>{{ old('message') }}</textarea></div>
        <div class="flex justify-end"><button class="min-h-12 rounded-xl bg-[#0b4f8a] px-8 text-sm font-bold text-white transition hover:bg-[#083c6a]" type="submit">إرسال التذكرة</button></div>
    </form>
</div>
@endsection
