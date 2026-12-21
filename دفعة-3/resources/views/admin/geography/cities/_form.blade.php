<form method="POST" action="{{ $action }}" class="mt-7 space-y-6">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-950">لا تستخدم بيانات رسمية دون مصدر موثوق. مرجع المصدر نص توثيقي يقدمه المسؤول ولا يتحقق النظام من صحته تلقائياً.</div>
    <div class="grid gap-5 sm:grid-cols-2">
        @if ($city)
            <div><span class="form-label">رمز المدينة الثابت</span><p class="form-input bg-slate-50 font-mono text-slate-600">{{ $city->code }}</p></div>
        @else
            <div><label class="form-label" for="code">رمز المدينة</label><input class="form-input font-mono uppercase" id="code" name="code" value="{{ old('code') }}" maxlength="30" pattern="[A-Za-z0-9][A-Za-z0-9_-]*" required><p class="form-help">يجب أن يكون الرمز فريداً داخل الولاية.</p></div>
        @endif
        <div>
            <label class="form-label" for="state_id">الولاية</label>
            @if ($stateLocked)
                <p class="form-input bg-slate-50 text-slate-700">{{ $city->state?->name_ar }} (مقفل لوجود فروع مرتبطة)</p>
                <input type="hidden" name="state_id" value="{{ $city->state_id }}">
            @else
                <select class="form-input" id="state_id" name="state_id" required><option value="">اختر ولاية نشطة</option>@foreach ($states as $state)<option value="{{ $state->id }}" @selected((string) old('state_id', $city?->state_id) === (string) $state->id)>{{ $state->name_ar }}</option>@endforeach</select>
                @if ($states->isEmpty())<p class="form-help text-amber-800">لا توجد ولاية نشطة. فعّل ولاية أو أضفها أولاً.</p>@endif
            @endif
        </div>
        <div><label class="form-label" for="name_ar">اسم المدينة بالعربية</label><input class="form-input" id="name_ar" name="name_ar" value="{{ old('name_ar', $city?->name_ar) }}" maxlength="120" required></div>
        <div><label class="form-label" for="name_en">اسم المدينة بالإنجليزية <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="name_en" name="name_en" value="{{ old('name_en', $city?->name_en) }}" maxlength="120" dir="ltr"></div>
        <div class="sm:col-span-2"><label class="form-label" for="source_reference">مرجع مصدر البيانات <span class="font-normal text-slate-500">(إلزامي لغير التجريبي)</span></label><textarea class="form-input min-h-24" id="source_reference" name="source_reference" maxlength="500" placeholder="اسم المصدر أو رابط الوثيقة أو مرجع داخلي موثق">{{ old('source_reference', $city?->source_reference) }}</textarea></div>
    </div>
    <div class="grid gap-3 sm:grid-cols-2">
        <div><label class="form-label" for="is_demo">تصنيف مصدر المدينة</label><select class="form-input" id="is_demo" name="is_demo" required><option value="" @selected(old('is_demo', $city?->is_demo === null ? '' : ($city->is_demo ? '1' : '0')) === '')>حدد التصنيف</option><option value="1" @selected((string) old('is_demo', $city?->is_demo === null ? '' : ($city->is_demo ? '1' : '0')) === '1')>تجريبية غير رسمية</option><option value="0" @selected((string) old('is_demo', $city?->is_demo === null ? '' : ($city->is_demo ? '1' : '0')) === '0')>غير تجريبية (يتطلب مرجع مصدر)</option></select><p class="form-help">السجلات القديمة غير المصنفة لا تُعامل كتجريبية أو رسمية تلقائياً؛ اختر تصنيفها بعد التحقق.</p></div>
        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input class="h-4 w-4 accent-emerald-700" type="checkbox" name="is_active" value="1" @checked(old('is_active', $city?->is_active ?? true))> إتاحة المدينة للعمليات الجديدة</label>
    </div>
    <p class="text-xs leading-6 text-slate-600">لا يمكن حذف المدينة أو نقلها بعد ربطها بالفروع. عطّل الفروع النشطة قبل تعطيلها، ويجب توثيق الولاية قبل اعتماد المدينة كغير تجريبية.</p>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.geography.cities.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white transition hover:bg-[#0b2a57)" type="submit">{{ $submitLabel }}</button></div>
</form>
