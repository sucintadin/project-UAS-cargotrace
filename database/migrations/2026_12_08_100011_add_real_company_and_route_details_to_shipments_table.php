<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('shipper_company', 180)->nullable()->after('customer_id');
            $table->string('consignee_company', 180)->nullable()->after('shipper_company');
            $table->string('route_corridor', 220)->nullable()->after('transport_mode');
            $table->string('vessel_or_fleet_name', 140)->nullable()->after('route_corridor');
            $table->text('cargo_manifest')->nullable()->after('cargo_type');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'shipper_company',
                'consignee_company',
                'route_corridor',
                'vessel_or_fleet_name',
                'cargo_manifest',
            ]);
        });
    }
};
