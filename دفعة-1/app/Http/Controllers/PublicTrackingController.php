<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function show(Request $request): View
    {
        $trackingNumber = trim((string) $request->query('tracking_number', ''));
        $shipment = null;
        $statusLabel = null;

        if ($trackingNumber !== '') {
            $request->validate([
                'tracking_number' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z0-9-]+$/'],
            ]);

            $shipment = Shipment::query()
                ->with([
                    'originBranch:id,name_ar',
                    'destinationBranch:id,name_ar',
                    'trackingEvents' => fn ($query) => $query
                        ->with(['status:id,code,name_ar', 'branch:id,name_ar'])
                        ->orderByDesc('occurred_at'),
                ])
                ->where('tracking_number', $trackingNumber)
                ->first();

            if ($shipment) {
                $statusLabel = ShipmentStatus::query()
                    ->where('code', $shipment->current_status?->value ?? (string) $shipment->current_status)
                    ->value('name_ar');
            }
        }

        return view('public.tracking', compact('shipment', 'trackingNumber', 'statusLabel'));
    }
}
