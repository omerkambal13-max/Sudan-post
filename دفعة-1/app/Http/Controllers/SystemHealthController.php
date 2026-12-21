<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SystemHealthController extends Controller
{
    public function public(): JsonResponse
    {
        $databaseOk = $this->databaseAvailable();

        return response()->json([
            'status' => $databaseOk ? 'ok' : 'degraded',
            'service' => 'sudan-post-platform',
            'timestamp' => now()->toIso8601String(),
        ], $databaseOk ? 200 : 503);
    }

    public function details(): JsonResponse
    {
        $databaseOk = $this->databaseAvailable();
        $storageOk = $this->storageWritable();
        $checks = [
            'database' => $databaseOk,
            'private_storage' => $storageOk,
            'geography_provenance_migration' => $this->columnExists('states', 'source_reference')
                && $this->columnExists('cities', 'source_reference')
                && $this->columnExists('cities', 'is_demo'),
            'notifications_table' => $this->tableExists('notifications'),
            'activity_log_append_only' => $this->tableExists('activity_logs')
                && $this->tableExists('shipment_tracking_events'),
        ];

        $healthy = collect($checks)->every(fn (bool $ok): bool => $ok);

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'environment' => app()->environment(),
            'debug' => config('app.debug'),
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $healthy ? 200 : 503);
    }

    private function databaseAvailable(): bool
    {
        try {
            DB::select('SELECT 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function storageWritable(): bool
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

    private function tableExists(string $table): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasTable($table);
        } catch (Throwable) {
            return false;
        }
    }

    private function columnExists(string $table, string $column): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
        } catch (Throwable) {
            return false;
        }
    }
}
