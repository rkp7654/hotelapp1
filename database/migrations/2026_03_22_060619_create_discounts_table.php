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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rate_plan_id')
                ->constrained('rate_plans')
                ->cascadeOnDelete();

            $table->foreignId('discount_type_id')
                ->constrained('discount_types')
                ->cascadeOnDelete();

            $table->decimal('value', 8, 2);

            $table->integer('min_days_before_checkin')->nullable();
            $table->integer('min_stay_days')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
