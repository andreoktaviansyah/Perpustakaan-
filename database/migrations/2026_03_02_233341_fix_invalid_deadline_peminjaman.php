<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix peminjaman yang deadline-nya sama atau kurang dari tanggal pinjam
        // Set deadline menjadi 7 hari setelah tanggal pinjam
        DB::statement("
            UPDATE peminjamen 
            SET deadline = DATE_ADD(tanggal_pinjam, INTERVAL 7 DAY)
            WHERE deadline <= tanggal_pinjam
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena ini adalah data fix
    }
};
