<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained('books_items')
                ->cascadeOnDelete();

            $table->date('issued_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();

            $table->enum('status', ['issued', 'returned'])->default('issued');
            $table->integer('fine')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
