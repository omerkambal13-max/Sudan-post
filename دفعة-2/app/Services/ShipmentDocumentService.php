<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ShipmentDocumentService
{
    public function upload(
        Shipment $shipment,
        User $actor,
        string $documentType,
        UploadedFile $file,
    ): ShipmentDocument {
        $storedPath = null;

        return DB::transaction(function () use ($shipment, $actor, $documentType, $file, &$storedPath): ShipmentDocument {
            $extension = strtolower($file->extension() ?: 'bin');
            $storedPath = $file->storeAs(
                "shipment-documents/{$shipment->id}",
                Str::uuid() . '.' . $extension,
                'local',
            );

            if (! $storedPath) {
                throw new \RuntimeException('تعذر حفظ ملف المستند.');
            }

            try {
                $document = ShipmentDocument::query()->create([
                    'shipment_id' => $shipment->id,
                    'document_type' => $documentType,
                    'file_path' => $storedPath,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'uploaded_by' => $actor->id,
                ]);

                ActivityLog::query()->create([
                    'user_id' => $actor->id,
                    'action' => 'shipment.document_uploaded',
                    'subject_type' => ShipmentDocument::class,
                    'subject_id' => $document->id,
                    'new_values' => [
                        'shipment_id' => $shipment->id,
                        'document_type' => $documentType,
                        'original_name' => $document->original_name,
                        'mime_type' => $document->mime_type,
                    ],
                ]);

                return $document;
            } catch (Throwable $exception) {
                Storage::disk('local')->delete($storedPath);

                throw $exception;
            }
        });
    }
}
