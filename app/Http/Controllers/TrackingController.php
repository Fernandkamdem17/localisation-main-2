<?php

namespace App\Http\Controllers;

use App\Events\LocationUpdated;
use App\Models\Location;
use Illuminate\Foundation\Events\LocaleUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Shipments\Models\Shipment;
use Illuminate\Support\Log;

class TrackingController extends Controller
{
    public function show($trackingNumber)
    {
        $shipment = Shipment::where('tracking_number', $trackingNumber)->firstOrFail();
        return view('tracking.map', compact('shipment'));
    }
}
