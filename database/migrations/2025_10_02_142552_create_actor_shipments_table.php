<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Actors\Models\Actor;
use Modules\Shipments\Models\Shipment;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actor_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Shipment::class)->constrained('shipments')->onDelete('cascade');
            $table->foreignIdFor(Actor::class)->constrained('actors')->onDelete('cascade');
            $table->timestamp('attribution_date');
            $table->string('comment');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actor_shipments');
    }
};
