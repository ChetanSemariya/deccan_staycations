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
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')
                ->comment("who placed the bid")
                ->constrained('users', 'id')
                ->cascadeOnDelete();
            $table->foreignId('customer_id')
                ->constrained('users', 'id')
                ->cascadeOnDelete();
            $table->foreignId('post_inquiry_id')
                ->constrained('post_inquiries', 'id')
                ->cascadeOnDelete();
    
            $table->decimal('bid_price', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->boolean('status')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
