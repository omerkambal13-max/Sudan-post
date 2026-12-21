<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AdminSystemController extends Controller
{
    public function status(Request $request): View
    {
        Gate::authorize('admin.manageUsers');

        $database = $this->checkDatabase();
        $storage = $this->checkPrivateStorage();
        $checks = [
            'قاعدة البيانات' => $database,
            'التخزين الخاص للمستندات والإثباتات' => $storage,
            'حقول توثيق البيانات الجغرافية' => $this->hasColumns(),
            'جدول الإشعارات' => $this->hasTable('notifications'),
            'سجل التدقيق وسجل التتبع' => $this->hasTable('activity_logs') && $this->hasTable('shipment_tracking_events'),
        ];
        $overall = collect($checks)->every(fn (bool $ok): bool => $ok);

        return view('admin.system.status', [
            'checks' => $checks,
            'overall' => $overall,
            'environment' => app()->environment(),
            'debug' => (bool) config('app.debug'),
            'queueConnection' => config('queue.default'),
            'cacheStore' => config('cache.default'),
            'sessionDriver' => config('session.driver'),
        ]);
    }

    private function checkDatabase(): bool
    {
        try {
            DB::select('SELECT 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function checkPrivateStorage(): bool
    {
        try {
            $probe = 'health/.probe-' . uniqid();
            Storage::disk('local')->put($probe, 'ok');
            $exists = Storage::disk('local')->exists($probe);
            Storage::disk('local')->delete($probe);

            return $exists;
        } catch (Throwable) {
            return false;
        }
    }

    private function hasColumns(): bool
    {
        return $this->hasTable('states')
            && $this->hasTable('cities')
            && Schema::hasColumn('states', 'source_reference')
            && Schema::hasColumn('cities', 'source_reference')
            && Schema::hasColumn('cities', 'is_demo');
    }

    private function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (Throwable) {
            return false;
        }
    }
}
