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
        Schema::create('driver_profile_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('police_clearance_certificate')->nullable();
            $table->date('police_clearance_certificate_validity')
                  ->nullable()
                  ->comment('police clearance certificate validity');
            $table->string('id_card')->nullable();
            $table->string('driving_license_number')->nullable();
            $table->date('driving_license_validity')->nullable();
            $table->string('selfie_photo')->nullable();
            $table->string('selfie_with_id_card')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_profile_information');
    }
};
