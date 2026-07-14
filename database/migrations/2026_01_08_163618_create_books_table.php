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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->foreignId('category_id')
                ->constrained('item_categories')
                ->cascadeOnDelete();
            $table->foreignId('faculty_id')
                ->constrained('departments')
                ->cascadeOnDelete();

            $table->string('publisher');
            $table->integer('publication_year');
            $table->string('edition');
            $table->integer('total_copies');
            $table->integer('accnofrom')->nullable();
            $table->integer('accnoto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
