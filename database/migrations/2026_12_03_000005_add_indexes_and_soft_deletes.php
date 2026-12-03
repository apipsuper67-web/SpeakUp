<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        Schema::table('profil_mentor', function (Blueprint $table) {
            $table->index('bidang_keahlian');
        });

        Schema::table('materi', function (Blueprint $table) {
            $table->softDeletes();
            $table->index(['mentor_id', 'created_at']);
            $table->index('topik');
        });

        Schema::table('pengajuan_mentor', function (Blueprint $table) {
            $table->index(['mentor_id', 'status']);
            $table->index(['peserta_id', 'status']);
        });

        Schema::table('ulasan_mentor', function (Blueprint $table) {
            $table->index('mentor_id');
        });

        Schema::table('latihan', function (Blueprint $table) {
            $table->index(['peserta_id', 'created_at']);
            $table->index(['materi_id', 'created_at']);
        });

        Schema::table('feedback', function (Blueprint $table) {
            $table->index('latihan_id');
            $table->index('mentor_id');
        });

        Schema::table('target_mingguan', function (Blueprint $table) {
            $table->unique(['peserta_id', 'minggu_mulai']);
        });

        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->softDeletes();
            $table->index(['mentor_id', 'status']);
            $table->index(['peserta_id', 'mentor_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->dropIndex(['mentor_id', 'status']);
            $table->dropIndex(['peserta_id', 'mentor_id', 'created_at']);
            $table->dropSoftDeletes();
        });

        Schema::table('target_mingguan', function (Blueprint $table) {
            $table->dropUnique(['peserta_id', 'minggu_mulai']);
        });

        Schema::table('feedback', function (Blueprint $table) {
            $table->dropIndex(['latihan_id']);
            $table->dropIndex(['mentor_id']);
        });

        Schema::table('latihan', function (Blueprint $table) {
            $table->dropIndex(['peserta_id', 'created_at']);
            $table->dropIndex(['materi_id', 'created_at']);
        });

        Schema::table('ulasan_mentor', function (Blueprint $table) {
            $table->dropIndex(['mentor_id']);
        });

        Schema::table('pengajuan_mentor', function (Blueprint $table) {
            $table->dropIndex(['mentor_id', 'status']);
            $table->dropIndex(['peserta_id', 'status']);
        });

        Schema::table('materi', function (Blueprint $table) {
            $table->dropIndex(['mentor_id', 'created_at']);
            $table->dropIndex(['topik']);
            $table->dropSoftDeletes();
        });

        Schema::table('profil_mentor', function (Blueprint $table) {
            $table->dropIndex(['bidang_keahlian']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });
    }
};
