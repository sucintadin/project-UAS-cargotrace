<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 40)->unique();
            $table->string('reference_code', 64)->nullable()->index();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->foreignId('origin_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_location_id')->constrained('locations')->restrictOnDelete();
            $table->string('transport_mode', 16)->default('sea')->index();
            $table->string('cargo_type', 100);
            $table->decimal('total_weight_kg', 12, 2)->default(0);
            $table->decimal('total_volume_cbm', 12, 2)->default(0);
            $table->decimal('declared_value_usd', 14, 2)->default(0);
            $table->string('current_status', 24)->default('CREATED')->index();
            $table->string('current_location_name')->nullable();
            $table->decimal('current_latitude', 10, 6)->nullable();
            $table->decimal('current_longitude', 10, 6)->nullable();
            $table->dateTime('expected_departure_at');
            $table->dateTime('actual_departure_at')->nullable();
            $table->dateTime('expected_arrival_at')->index();
            $table->dateTime('estimated_arrival_at')->nullable();
            $table->dateTime('actual_arrival_at')->nullable();
            $table->boolean('is_delayed')->default(false)->index();
            $table->decimal('delay_hours', 8, 2)->default(0);
            $table->string('delay_severity', 16)->default('NONE')->index();
            $table->text('delay_reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'current_status']);
            $table->index(['carrier_id', 'current_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
