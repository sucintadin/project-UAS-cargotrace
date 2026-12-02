<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function index(Request $request): View
    {
        $queryNumber = trim((string) $request->query('tracking_number', ''));
        $shipment = null;

        if ($queryNumber !== '') {
            $shipment = Shipment::query()
                ->with(['carrier', 'origin', 'destination', 'trackingEvents'])
                ->where('shipment_number', $queryNumber)
                ->first();
        }

        $sampleNumbers = Shipment::query()
            ->whereIn('shipment_number', ['SHP-2026-001284', 'SHP-2026-00123', 'SHP-2026-001280'])
            ->pluck('shipment_number')
            ->all();

        return view('public.portal', [
            'queryNumber' => $queryNumber,
            'shipment' => $shipment,
            'sampleNumbers' => $sampleNumbers,
        ]);
    }
}
