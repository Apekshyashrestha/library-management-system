<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->integer('fine_days_late')->default(0)->after('fine');
            $table->timestamp('fine_paid_at')->nullable()->after('fine_days_late');
        });

        Schema::table('fine_rules', function (Blueprint $table) {
            $table->integer('issue_days')->nullable()->after('fine_per_day');
            $table->integer('max_items')->nullable()->after('issue_days');
        });

        Schema::table('department_policies', function (Blueprint $table) {
            $table->integer('max_items')->nullable()->after('issue_days');
        });

        Schema::table('patron_fine_rules', function (Blueprint $table) {
            $table->integer('issue_days')->nullable()->after('fine_per_day');
            $table->integer('max_items')->nullable()->after('issue_days');
        });
    }

    public function down(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->dropColumn(['fine_days_late', 'fine_paid_at']);
        });

        Schema::table('fine_rules', function (Blueprint $table) {
            $table->dropColumn(['issue_days', 'max_items']);
        });

        Schema::table('department_policies', function (Blueprint $table) {
            $table->dropColumn('max_items');
        });

        Schema::table('patron_fine_rules', function (Blueprint $table) {
            $table->dropColumn(['issue_days', 'max_items']);
        });
    }
};
