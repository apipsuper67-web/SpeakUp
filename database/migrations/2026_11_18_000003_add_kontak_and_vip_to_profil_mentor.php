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
            $table->string('no_wa')->nullable()->after('bio');
            $table->unsignedInteger('tarif_vip')->default(150000)->after('no_wa');
            $table->string('link_zoom_vip')->nullable()->after('tarif_vip');
            $table->string('jadwal_vip')->nullable()->after('link_zoom_vip');
        });

        // Tabel pemesanan sesi VIP 1-on-1
        Schema::create('sesi_vip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('tarif');
            $table->dateTime('jadwal_sesi');
            $table->enum('status', ['menunggu_konfirmasi', 'terkonfirmasi', 'selesai', 'dibatalkan'])->default('menunggu_konfirmasi');
            $table->string('link_meeting')->nullable();
            $table->text('catatan_peserta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesi_vip');
        Schema::table('profil_mentor', function (Blueprint $table) {
            $table->dropColumn(['no_wa', 'tarif_vip', 'link_zoom_vip', 'jadwal_vip']);
        });
    }
};
