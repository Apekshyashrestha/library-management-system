<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books_items', function (Blueprint $table) {
            $table->timestamp('last_printed_at')->nullable()->after('barcode');
        });
    }

    public function down(): void
    {
        Schema::table('books_items', function (Blueprint $table) {
            $table->dropColumn('last_printed_at');
        });
    }
};
