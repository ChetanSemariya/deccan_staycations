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
        Schema::create('driver_business_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('director_name')->nullable();
            $table->string('country', 50)->nullable();
            $table->string('country_code', 30)->nullable();
            $table->string('mobile_number', 100)->nullable();
            $table->string('company_email')->nullable();
            $table->string('business_address')->nullable();
            $table->string('business_address_lat')->nullable();
            $table->string('business_address_lng')->nullable();
            $table->string('office_phone', 30)->nullable();
            $table->string('director_id_card')->nullable();
            $table->string('business_license')->nullable();
            $table->string('company_tax_id')->nullable();
            $table->string('primary_contact_name')->nullable();
            $table->string('primary_contact_mobile', 50)->nullable();
            $table->string('secondary_contact_name')->nullable();
            $table->string('secondary_contact_mobile', 50)->nullable();
            $table->boolean('status')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
        
        // add status col in profile Information table
        Schema::table('driver_profile_information', function (Blueprint $table) {
            $table->boolean('status')->after('selfie_with_id_card')->default(0);
        });
        
        // add status col in vehicle details table
        Schema::table('driver_vehicle_details', function (Blueprint $table) {
            $table->string('manufacture_year')->change();
            $table->boolean('status')->after('kir_validity')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_business_information');
    }
};
