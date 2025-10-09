<?php

namespace Modules\Shipments\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Actors\Models\Actor;
use Modules\Customers\Models\Customer;

// use Modules\Shipments\Database\Factories\ShipmentFactory;

class Shipment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'customer_id',
        'tracking_number',
        'shipment_date',
        'delivery_adress',
        'recipient',
        'package_number',
        'total_weight',
        'total_volume',
        'shipment_fees',
        'value_package',
        'description',
        'status',
        'slug',
    ];

    protected $casts = [
        'shipment_date' => 'datetime'
    ];

    public function customer()
    {
        return $this->belongsTo((Customer::class));
    }

    public function actors()
    {
        return $this->belongsToMany(Actor::class, 'actor_shipment')->withPivot('attribution_date', 'comment');
    }

    // Retourne les coordonnées GPS du client sous forme de tableau
    public function clientCoords()
    {
        $coords = json_decode($this->customer->gps_coordinates ?? '{}', true);

        return [
            'lat' => $coords['latitude'] ?? 0,
            'lng' => $coords['longitude'] ?? 0,
        ];
    }

    // protected static function newFactory(): ShipmentFactory
    // {
    //     // return ShipmentFactory::new();
    // }
}
