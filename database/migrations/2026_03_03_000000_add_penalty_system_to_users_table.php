<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('penalty_points')->default(0)->after('is_active');
            $table->integer('max_borrow_limit')->default(3)->after('penalty_points');
            $table->integer('max_borrow_days')->default(10)->after('max_borrow_limit');
            $table->timestamp('penalty_reset_at')->nullable()->after('max_borrow_days');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['penalty_points', 'max_borrow_limit', 'max_borrow_days', 'penalty_reset_at']);
        });
    }
};
