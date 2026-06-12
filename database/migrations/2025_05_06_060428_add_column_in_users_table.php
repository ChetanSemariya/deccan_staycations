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
        Schema::table('users', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('name');
            $table->string('type', 30)->nullable()->after('company_name');
            $table->string('country_code', 30)->nullable()->after('email');
            $table->string('mobile_number', 100)->nullable()->unique()->after('country_code');
            $table->string('image')->nullable()->after('mobile_number');
            $table->string('address')->nullable()->after('image');
            $table->string('lat')->nullable()->after('address');
            $table->string('lng')->nullable()->after('lat');
            $table->string('description')->nullable()->after('lng');
            $table->boolean('status')->default(0)->after('description');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropUnique('users_mobile_number_unique');
            $table->dropColumn([
                'company_name',
                'type',
                'country_code',
                'mobile_number',
                'image',
                'address',
                'lat',
                'lng',
                'description',
                'status',
            ]);
        });
    }
};
