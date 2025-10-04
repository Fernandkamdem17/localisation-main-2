<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Actors\Models\Actor;
use Modules\Customers\Models\Customer;
use Pest\ArchPresets\Custom;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Customer::class)->constrained('customers')->onDelete('cascade');
            $table->string('tracking_number')->unique();
            $table->timestamp('shipment_date');
            $table->string('delivery_adress');
            $table->string('recipient');
            $table->integer('package_number')->default(1);
            $table->decimal('total_weight', 8, 2);
            $table->decimal('total_volume', 8, 2)->nullable();
            $table->decimal('value_package', 15, 2);
            $table->decimal('shipment_fees', 15, 2)->default('1000');
            $table->string('description')->nullable();
            $table->string('slug');
            $table->enum('status', ['pending', 'in_transit', 'out_for_delivery', 'delivered', 'exception'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
