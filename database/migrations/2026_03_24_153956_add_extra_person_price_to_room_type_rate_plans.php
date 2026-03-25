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
        Schema::table('room_type_rate_plans', function (Blueprint $table) {
            Schema::table('room_type_rate_plans', function (Blueprint $table) {
                $table->decimal('extra_person_price', 10, 2)
                    ->default(0)
                    ->after('base_price');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_type_rate_plans', function (Blueprint $table) {
            Schema::table('room_type_rate_plans', function (Blueprint $table) {
                $table->dropColumn('extra_person_price');
            });
        });
    }
};
