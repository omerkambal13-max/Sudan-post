<form method="POST" action="{{ $action }}" class="mt-7 space-y-6">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-950">لا تستخدم بيانات رسمية دون مصدر موثوق. مرجع المصدر نص توثيقي يقدمه المسؤول ولا يتحقق النظام من صحته تلقائياً.</div>
    <div class="grid gap-5 sm:grid-cols-2">
        @if ($state)
            <div><span class="form-label">رمز الولاية الثابت</span><p class="form-input bg-slate-50 font-mono text-slate-600">{{ $state->code }}</p></div>
        @else
            <div><label class="form-label" for="code">رمز الولاية</label><input class="form-input font-mono uppercase" id="code" name="code" value="{{ old('code') }}" maxlength="30" pattern="[A-Za-z0-9][A-Za-z0-9_-]*" required><p class="form-help">أحرف وأرقام وشرطة أو شرطة سفلية؛ يُحفظ الرمز بالأحرف الكبيرة.</p></div>
        @endif
        <div><label class="form-label" for="name_ar">اسم الولاية بالعربية</label><input class="form-input" id="name_ar" name="name_ar" value="{{ old('name_ar', $state?->name_ar) }}" maxlength="120" required></div>
        <div><label class="form-label" for="name_en">اسم الولاية بالإنجليزية <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="name_en" name="name_en" value="{{ old('name_en', $state?->name_en) }}" maxlength="120" dir="ltr"></div>
        <div class="sm:col-span-2"><label class="form-label" for="source_reference">مرجع مصدر البيانات <span class="font-normal text-slate-500">(إلزامي لغير التجريبي)</span></label><textarea class="form-input min-h-24" id="source_reference" name="source_reference" maxlength="500" placeholder="اسم المصدر أو رابط الوثيقة أو مرجع داخلي موثق">{{ old('source_reference', $state?->source_reference) }}</textarea></div>
    </div>
    <div class="grid gap-3 sm:grid-cols-2">
        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_demo" value="0"><input class="h-4 w-4 accent-amber-600" type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $state?->is_demo ?? true))> بيانات تجريبية غير رسمية</label>
        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input class="h-4 w-4 accent-emerald-700" type="checkbox" name="is_active" value="1" @checked(old('is_active', $state?->is_active ?? true))> إتاحة الولاية للعمليات الجديدة</label>
    </div>
    <p class="text-xs leading-6 text-slate-600">لا يمكن حذف الولاية. قبل تعطيلها عطّل المدن والفروع المرتبطة وقواعد التسعير النشطة. لا يمكن تحويلها إلى تجريبية ما دامت مرتبطة ببيانات غير تجريبية.</p>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.geography.states.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white transition hover:bg-[#0b2a57)" type="submit">{{ $submitLabel }}</button></div>
</form>
