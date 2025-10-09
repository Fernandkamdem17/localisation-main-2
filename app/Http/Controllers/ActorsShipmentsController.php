<?php

namespace App\Http\Controllers;

use App\Models\ActorShipment;
use Illuminate\Http\Request;

class ActorsShipmentsController extends Controller
{

    public function historic(Request $request)
    {
        $shipmentId = $request->input('shipment_id');
        $tracking_number=$request->input('tracking_number');

        $historics = ActorShipment::where('shipment_id', $shipmentId)->get();

        return view('historic', compact('historics', 'tracking_number'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'actor_id' => ['required', 'numeric', 'exists:actors,id'],
            'comment' => ['required', 'string'],
            'shipment_id' => ['required', 'numeric', 'exists:shipments,id'],
        ]);

        ActorShipment::create(
            [
                'shipment_id' => $validated['shipment_id'],
                'actor_id' => $validated['actor_id'],
                'attribution_date' => now(),
                'comment' => $validated['comment']
            ]
        );

        return redirect()->route('shipments.index')->with('attribution_success', 'Colis attribué qvec succès');
    }
}
