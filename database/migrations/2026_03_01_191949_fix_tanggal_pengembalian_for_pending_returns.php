<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Reset tanggal_pengembalian untuk peminjaman yang statusnya menunggu_pengembalian
        // Karena tanggal pengembalian seharusnya diisi saat admin/petugas approve, bukan saat user mengajukan
        DB::table('peminjamen')
            ->where('status', 'menunggu_pengembalian')
            ->update(['tanggal_pengembalian' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena ini adalah data fix
    }
};
