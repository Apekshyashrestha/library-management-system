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
        Schema::create('fine_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('item_categories')
                ->cascadeOnDelete();

            $table->integer('fine_per_day')->default(5);
            $table->text('description')->nullable();

            $table->timestamps();

            // Ensure only one rule per category
            $table->unique('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fine_rules');
    }
};
