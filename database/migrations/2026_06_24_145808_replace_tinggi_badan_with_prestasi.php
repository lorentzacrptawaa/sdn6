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

            // Hapus kolom tinggi_badan
            $table->dropColumn('tinggi_badan');

            // Tambah kolom tanggal_lahir
            $table->integer('tanggal_lahir')->after('usia');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            // Hapus kolom tanggal_lahir
            $table->dropColumn('tanggal_lahir');

            // Kembalikan kolom tinggi_badan
            $table->integer('tinggi_badan')->after('usia');

        });
    }
};