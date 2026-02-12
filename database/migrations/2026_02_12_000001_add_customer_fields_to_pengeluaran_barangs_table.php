<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengeluaran_barangs', function (Blueprint $table) {
            $table->string('nama_pelanggan')->nullable()->after('nama_petugas');
            $table->text('alamat')->nullable()->after('nama_pelanggan');
            $table->string('nomor_hp')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('pengeluaran_barangs', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'alamat', 'nomor_hp']);
        });
    }
};
