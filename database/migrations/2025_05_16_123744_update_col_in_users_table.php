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
            $table->string('name')->nullable()->change();
        });

        if (Schema::hasColumn('users', 'description') && ! Schema::hasColumn('users', 'account_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('description', 'account_type');
            });
        }

        if (! Schema::hasColumn('users', 'operating_area')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('operating_area')->nullable()->after('lng');
                $table->string('operating_area_lat')->nullable()->after('operating_area');
                $table->string('operating_area_lng')->nullable()->after('operating_area_lat');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'operating_area_lng')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn([
                    'operating_area',
                    'operating_area_lat',
                    'operating_area_lng',
                ]);
            });
        }

        if (Schema::hasColumn('users', 'account_type') && ! Schema::hasColumn('users', 'description')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('account_type', 'description');
            });
        }
    }
};
