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
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Tambahkan kolom untuk perhitungan SAW hanya jika belum ada
            if (!Schema::hasColumn('pendaftarans', 'jarak')) {
                $table->float('jarak')->after('alamat'); // km
            }
            if (!Schema::hasColumn('pendaftarans', 'usia')) {
                $table->integer('usia')->after('jarak'); // tahun
            }
            if (!Schema::hasColumn('pendaftarans', 'tanggal_lahir')) {
                $table->float('tanggal_lahir')->after('usia'); // cm
            }
            if (!Schema::hasColumn('pendaftarans', 'skor_akhir')) {
                $table->float('skor_akhir')->nullable()->after('tanggal_lahir'); // hasil SAW
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Hapus kolom jika rollback, hanya jika ada
            if (Schema::hasColumn('pendaftarans', 'jarak')) {
                $table->dropColumn('jarak');
            }
            if (Schema::hasColumn('pendaftarans', 'usia')) {
                $table->dropColumn('usia');
            }
            if (Schema::hasColumn('pendaftarans', 'tanggal_lahir')) {
                $table->dropColumn('tanggal_lahir');
            }
            if (Schema::hasColumn('pendaftarans', 'skor_akhir')) {
                $table->dropColumn('skor_akhir');
            }
        });
    }
};
