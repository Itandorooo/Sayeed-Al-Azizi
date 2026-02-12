<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengeluaran_barangs')) {
            Schema::table('pengeluaran_barangs', function (Blueprint $table) {
                if (!Schema::hasColumn('pengeluaran_barangs', 'nama_pelanggan')) {
                    $table->string('nama_pelanggan')->nullable()->after('nomor_pengeluaran');
                }
                if (!Schema::hasColumn('pengeluaran_barangs', 'alamat')) {
                    $table->text('alamat')->nullable()->after('nama_pelanggan');
                }
                if (!Schema::hasColumn('pengeluaran_barangs', 'nomor_hp')) {
                    $table->string('nomor_hp')->nullable()->after('alamat');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengeluaran_barangs')) {
            Schema::table('pengeluaran_barangs', function (Blueprint $table) {
                if (Schema::hasColumn('pengeluaran_barangs', 'nomor_hp')) {
                    $table->dropColumn('nomor_hp');
                }
                if (Schema::hasColumn('pengeluaran_barangs', 'alamat')) {
                    $table->dropColumn('alamat');
                }
                if (Schema::hasColumn('pengeluaran_barangs', 'nama_pelanggan')) {
                    $table->dropColumn('nama_pelanggan');
                }
            });
        }
    }
};
