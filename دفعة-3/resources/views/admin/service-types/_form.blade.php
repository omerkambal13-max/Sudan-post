<form method="POST" action="{{ $action }}" class="mt-7 space-y-6">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm leading-6 text-sky-950">
        يدعم هذا الإصدار الخدمات الداخلية فقط. إعداد الخدمات الدولية يحتاج بيانات الدول والعناوين وإجراءات الجمارك قبل إتاحتها.
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        @if ($serviceType)
            <div><span class="form-label">رمز الخدمة الثابت</span><p class="form-input bg-slate-50 font-mono text-slate-600">{{ $serviceType->code }}</p></div>
        @else
            <div><label class="form-label" for="code">رمز الخدمة</label><input class="form-input font-mono uppercase" id="code" name="code" value="{{ old('code') }}" maxlength="40" pattern="[A-Za-z0-9][A-Za-z0-9_-]*" required><p class="form-help">أحرف وأرقام وشرطة أو شرطة سفلية؛ يُحفظ الرمز بالأحرف الكبيرة.</p></div>
        @endif
        <div><label class="form-label" for="name_ar">اسم الخدمة بالعربية</label><input class="form-input" id="name_ar" name="name_ar" value="{{ old('name_ar', $serviceType?->name_ar) }}" maxlength="160" required></div>
        <div><label class="form-label" for="name_en">اسم الخدمة بالإنجليزية <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="name_en" name="name_en" value="{{ old('name_en', $serviceType?->name_en) }}" maxlength="160" dir="ltr"></div>
        <div><span class="form-label">نطاق الخدمة</span><p class="form-input bg-slate-50 text-slate-700">داخلي</p><input type="hidden" name="shipping_scope" value="domestic"></div>
        <div><label class="form-label" for="min_weight_kg">أقل وزن (كجم)</label><input class="form-input" id="min_weight_kg" name="min_weight_kg" type="number" step="0.001" min="0" value="{{ old('min_weight_kg', $serviceType?->min_weight_kg ?? '0.000') }}" required></div>
        <div><label class="form-label" for="max_weight_kg">أعلى وزن (كجم) <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="max_weight_kg" name="max_weight_kg" type="number" step="0.001" min="0.001" value="{{ old('max_weight_kg', $serviceType?->max_weight_kg) }}"></div>
        <div><label class="form-label" for="estimated_days">المدة التقديرية بالأيام <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="estimated_days" name="estimated_days" type="number" min="1" max="65535" value="{{ old('estimated_days', $serviceType?->estimated_days) }}"></div>
    </div>
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input class="h-4 w-4 accent-emerald-700" type="checkbox" name="is_active" value="1" @checked(old('is_active', $serviceType?->is_active ?? true))> إتاحة الخدمة للطلبات الجديدة</label>
    <p class="text-xs leading-6 text-slate-600">رمز الخدمة ثابت بعد الإنشاء. تعطيل الخدمة يمنع استخدامها للطلبات الجديدة ويحافظ على الشحنات وقواعد التسعير السابقة.</p>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.service-types.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white transition hover:bg-[#0b2a57]" type="submit">{{ $submitLabel }}</button></div>
</form>
