@extends(auth()->user()->account_type === 'employee' ? 'layouts.admin' : 'layouts.customer')

@section('title', 'الإشعارات | البريد الوطني السوداني')

@section('content')
<div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
    <div><span class="section-kicker">المستجدات</span><h1 class="section-title">الإشعارات</h1><p class="mt-2 text-sm text-slate-600">يتم حفظ الإشعارات داخل حسابك فقط.</p></div>
    @if (auth()->user()->unreadNotifications()->exists())
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="min-h-11 rounded-xl border border-sky-200 px-5 text-sm font-bold text-sky-800" type="submit">تعليم الكل كمقروء</button>
        </form>
    @endif
</div>
<section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    @if ($notifications->isEmpty())
        <div class="px-5 py-14 text-center text-sm text-slate-500">لا توجد إشعارات في حسابك.</div>
    @else
        <div class="divide-y divide-slate-100">
            @foreach ($notifications as $notification)
                <article @class(['p-5', 'bg-sky-50/40' => is_null($notification->read_at)])>
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div>
                            <strong class="block text-sm text-slate-900">{{ $notification->data['title'] ?? 'إشعار جديد' }}</strong>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $notification->data['body'] ?? '' }}</p>
                            <time class="mt-2 block text-xs text-slate-400">{{ $notification->created_at?->format('Y/m/d H:i') }}</time>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            @if (is_null($notification->read_at))
                                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-800">غير مقروء</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">مقروء</span>
                            @endif
                            @if (! empty($notification->data['url']))
                                <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                    @csrf
                                    <button class="min-h-9 rounded-xl border border-slate-200 px-3 text-xs font-bold text-slate-700" type="submit">فتح</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $notifications->links() }}</div>
    @endif
</section>
@endsection
