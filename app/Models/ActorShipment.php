<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Actors\Models\Actor;
use Modules\Shipments\Models\Shipment;

class ActorShipment extends Model
{
    protected $fillable = [
        'shipment_id',
        'actor_id',
        'attribution_date',
        'comment'
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function actor()
    {
        return $this->belongsTo(Actor::class);
    }
}
