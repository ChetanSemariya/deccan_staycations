<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('driver_vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicle_type')->nullable()->constrained('vehicles')->cascadeOnDelete();
            $table->string('vehicle_brand')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->date('manufacture_year')->nullable();
            $table->string('vehicle_id_number')->nullable();
            $table->string('vin_validity')->nullable()->comment('vehicle_id_number_expiry');
            $table->string('vehicle_registration_certificate')->nullable();
            $table->date('stnk_validity')->nullable()->comment('registration_certificate_expiry');
            $table->string('vehicle_inspection_card')->nullable();
            $table->string('kir_validity')->nullable()->comment('inspection_card_validity');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_vehicle_details');
    }
};
