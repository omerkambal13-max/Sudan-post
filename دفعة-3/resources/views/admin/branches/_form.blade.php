<form method="POST" action="{{ $action }}" class="mt-7 space-y-6">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-950">
        استخدم بيانات جغرافية موثقة فقط. القوائم تعرض الولايات والمدن النشطة الموجودة في النظام، ولا تُنشئ بيانات رسمية تلقائياً.
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        @if ($branch)
            <div><span class="form-label">رمز الفرع الثابت</span><p class="form-input bg-slate-50 font-mono text-slate-600">{{ $branch->code }}</p></div>
        @else
            <div><label class="form-label" for="code">رمز الفرع</label><input class="form-input font-mono uppercase" id="code" name="code" value="{{ old('code') }}" maxlength="40" pattern="[A-Za-z0-9][A-Za-z0-9_-]*" required><p class="form-help">أحرف وأرقام وشرطة أو شرطة سفلية؛ يُحفظ الرمز بالأحرف الكبيرة.</p></div>
        @endif
        <div><label class="form-label" for="name_ar">اسم الفرع بالعربية</label><input class="form-input" id="name_ar" name="name_ar" value="{{ old('name_ar', $branch?->name_ar) }}" maxlength="160" required></div>
        <div><label class="form-label" for="name_en">اسم الفرع بالإنجليزية <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="name_en" name="name_en" value="{{ old('name_en', $branch?->name_en) }}" maxlength="160" dir="ltr"></div>
        <div>
            <label class="form-label" for="city_id">المدينة والولاية</label>
            @if ($locationLocked)
                <p class="form-input bg-slate-50 text-slate-700">{{ $branch->state?->name_ar }} · {{ $branch->city?->name_ar }} (مقفل لوجود سجلات تشغيلية)</p>
                <input type="hidden" name="city_id" value="{{ $branch->city_id }}">
            @else
                <select class="form-input" id="city_id" name="city_id" required><option value="">اختر المدينة</option>@foreach ($cities as $city)<option value="{{ $city->id }}" @selected((string) old('city_id', $branch?->city_id) === (string) $city->id)>{{ $city->name_ar }} · {{ $city->state->name_ar }}</option>@endforeach</select>
                @if ($cities->isEmpty())<p class="form-help text-amber-800">لا توجد مدينة نشطة. يجب تهيئة البيانات الجغرافية الموثقة قبل إضافة فرع.</p>@endif
            @endif
        </div>
        <div><label class="form-label" for="phone">رقم الهاتف <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="phone" name="phone" value="{{ old('phone', $branch?->phone) }}" maxlength="30" dir="ltr"></div>
        <div class="sm:col-span-2"><label class="form-label" for="address">العنوان التفصيلي <span class="font-normal text-slate-500">(اختياري)</span></label><input class="form-input" id="address" name="address" value="{{ old('address', $branch?->address) }}" maxlength="255"></div>
    </div>
    <fieldset class="rounded-xl border border-slate-200 p-4">
        <legend class="px-2 text-sm font-extrabold text-slate-800">ساعات العمل (اختيارية)</legend>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (['sun' => 'الأحد', 'mon' => 'الاثنين', 'tue' => 'الثلاثاء', 'wed' => 'الأربعاء', 'thu' => 'الخميس', 'fri' => 'الجمعة', 'sat' => 'السبت'] as $day => $dayLabel)
                <div><label class="form-label" for="working_hours_{{ $day }}">{{ $dayLabel }}</label><input class="form-input" id="working_hours_{{ $day }}" name="working_hours[{{ $day }}]" value="{{ old('working_hours.' . $day, data_get($branch?->working_hours, $day)) }}" maxlength="100" placeholder="مثال: 08:00 - 14:00"></div>
            @endforeach
        </div>
    </fieldset>
    <div class="grid gap-3 sm:grid-cols-2">
        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_demo" value="0"><input class="h-4 w-4 accent-amber-600" type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $branch?->is_demo ?? true))> بيانات تجريبية غير رسمية</label>
        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-slate-800"><input type="hidden" name="is_active" value="0"><input class="h-4 w-4 accent-emerald-700" type="checkbox" name="is_active" value="1" @checked(old('is_active', $branch?->is_active ?? true))> إتاحة الفرع للعمليات الجديدة</label>
    </div>
    <p class="text-xs leading-6 text-slate-600">أزل علامة «تجريبي» فقط بعد توثيق المدينة والولاية بمراجع مصادرها من قسم البيانات الجغرافية. لا يمكن حذف الفروع أو تغيير موقع فرع مرتبط بسجلات تشغيلية؛ أنشئ فرعاً جديداً وعطّل القديم بدلاً من ذلك.</p>
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a href="{{ route('admin.branches.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-5 text-sm font-bold text-slate-700">إلغاء</a><button class="min-h-11 rounded-xl bg-[#071b3a] px-6 text-sm font-bold text-white transition hover:bg-[#0b2a57)" type="submit">{{ $submitLabel }}</button></div>
</form>
