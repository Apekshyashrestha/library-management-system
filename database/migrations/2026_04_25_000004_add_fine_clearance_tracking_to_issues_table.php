<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->foreignId('fine_cleared_by_admin_id')
                ->nullable()
                ->after('fine_paid_at')
                ->constrained('admins')
                ->nullOnDelete();
            $table->text('fine_clear_remarks')->nullable()->after('fine_cleared_by_admin_id');
        });
    }

    public function down(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->dropConstrainedForeignId('fine_cleared_by_admin_id');
            $table->dropColumn('fine_clear_remarks');
        });
    }
};
