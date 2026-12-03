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
        Schema::table('profil_mentor', function (Blueprint $table) {
            $table->string('foto_qris')->nullable()->after('jadwal_vip');
        });

        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->after('catatan_peserta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->dropColumn('bukti_bayar');
        });
        Schema::table('profil_mentor', function (Blueprint $table) {
            $table->dropColumn('foto_qris');
        });
    }
};
