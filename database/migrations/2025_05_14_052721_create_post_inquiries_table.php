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
        Schema::create('post_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->nullable()->index();
            $table->string('pickup_location')->nullable();
            $table->string('pickup_loc_lat')->nullable();
            $table->string('pickup_loc_lng')->nullable();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->cascadeOnDelete();
            $table->text('goods_description')->nullable();
            $table->decimal('estimated_weight', 10, 2)->nullable()->comment('In kilograms');
            $table->date('schedule_date')->nullable();
            $table->time('schedule_time')->nullable();
            $table->decimal('budget_price', 10, 2)->nullable();
            $table->string('job_number')->nullable()->unique();
            $table->text('driver_notes')->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_contact_number',50)->nullable();
            $table->boolean('pickup_loc_status')->default(0);
            $table->boolean('status')->default(0)->comment('Inquiry status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_inquiries');
    }
};
