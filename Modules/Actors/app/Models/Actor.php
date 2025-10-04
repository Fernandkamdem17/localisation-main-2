<?php

namespace Modules\Actors\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Shipments\Models\Shipment;

// use Modules\Actors\Database\Factories\ActorFactory;

class Actor extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'function',
        'slug',
        'email_verified_at',
        'verification_code',
        'code_expires_at',
    ];

    protected $casts = [
        'code_expires_at' => 'datetime',
        'email_verified_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function shipments()
    {
        return $this->belongsToMany(Shipment::class, 'actor_shipment')->withPivot('attribution_date', 'comment');
    }

    // protected static function newFactory(): ActorFactory
    // {
    //     // return ActorFactory::new();
    // }
}
