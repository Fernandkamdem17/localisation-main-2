<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActorShipment extends Model
{
    protected $fillable = [
        'shipment_id',
        'actor_id',
        'attribution_date',
        'comment'
    ];
}
