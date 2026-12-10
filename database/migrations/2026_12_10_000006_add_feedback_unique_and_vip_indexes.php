<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->unique(['latihan_id', 'mentor_id'], 'feedback_latihan_mentor_unique');
        });

        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->index(['mentor_id', 'status'], 'sesi_vip_mentor_status_idx');
            $table->index(['peserta_id', 'mentor_id', 'status'], 'sesi_vip_peserta_mentor_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropUnique('feedback_latihan_mentor_unique');
        });

        Schema::table('sesi_vip', function (Blueprint $table) {
            $table->dropIndex('sesi_vip_mentor_status_idx');
            $table->dropIndex('sesi_vip_peserta_mentor_status_idx');
        });
    }
};
