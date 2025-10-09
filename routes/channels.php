<?php

use App\Models\ActorShipment;
use Illuminate\Support\Facades\Broadcast;
use Modules\Shipments\Models\Shipment;
use Illuminate\Support\Facades\Log;

// Channel privé pour le suivi en direct

Broadcast::channel('travel-live-location.{tracking_code}', function ($user, $tracking_code) {

    $shipment = Shipment::where('tracking_number', $tracking_code)->first();
    if (!$shipment) return false;

    $actor_shipment = ActorShipment::where('shipment_id', $shipment->id)
        ->orderBy('created_at', 'desc')
        ->first();

    if (!$actor_shipment) return false;

    $actor_user_id = $actor_shipment->actor?->user_id;

    return in_array($user->id, [$shipment->customer_id, $actor_user_id]);
});


Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
