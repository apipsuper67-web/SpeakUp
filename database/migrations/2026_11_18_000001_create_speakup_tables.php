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
        // 2. profil_mentor: id, user_id (FK users, unique, relasi 1-1), foto (nullable), bidang_keahlian (varchar), pengalaman_tahun (tinyint), pendidikan (varchar), bio (text), kuota_maks (tinyint, default 5), timestamps.
        Schema::create('profil_mentor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('foto')->nullable();
            $table->string('bidang_keahlian')->default('Public Speaking');
            $table->unsignedTinyInteger('pengalaman_tahun')->default(0);
            $table->string('pendidikan')->default('-');
            $table->text('bio')->nullable();
            $table->unsignedTinyInteger('kuota_maks')->default(5);
            $table->timestamps();
        });

        // 3. materi: id, mentor_id (FK users), judul, isi (text), topik (varchar), target_durasi_detik (int), timestamps.
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('isi');
            $table->string('topik');
            $table->integer('target_durasi_detik');
            $table->timestamps();
        });

        // 4. pengajuan_mentor: id, peserta_id (FK users), mentor_id (FK users), status (enum: pending, aktif, ditolak, selesai), tanggal_pengajuan (datetime), timestamps. Tambahkan unique index pada (peserta_id, mentor_id).
        Schema::create('pengajuan_mentor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['pending', 'aktif', 'ditolak', 'selesai'])->default('pending');
            $table->dateTime('tanggal_pengajuan');
            $table->timestamps();

            $table->unique(['peserta_id', 'mentor_id']);
        });

        // 5. ulasan_mentor: id, peserta_id (FK users), mentor_id (FK users), rating (tinyint, 1 sampai 5), komentar (text, nullable), timestamps. Tambahkan unique index pada (peserta_id, mentor_id).
        Schema::create('ulasan_mentor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['peserta_id', 'mentor_id']);
        });

        // 6. latihan: id, peserta_id (FK users), materi_id (FK materi), durasi_detik (int), transkrip (text), sumber (enum: teks, suara), skor (tinyint, nullable), kelebihan (text, nullable), saran (json, nullable), timestamps.
        Schema::create('latihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->integer('durasi_detik');
            $table->text('transkrip');
            $table->enum('sumber', ['teks', 'suara'])->default('teks');
            $table->unsignedTinyInteger('skor')->nullable();
            $table->text('kelebihan')->nullable();
            $table->json('saran')->nullable();
            $table->timestamps();
        });

        // 7. feedback: id, latihan_id (FK latihan), mentor_id (FK users), catatan (text), timestamps.
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('latihan_id')->constrained('latihan')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->text('catatan');
            $table->timestamps();
        });

        // 8. target_mingguan: id, peserta_id (FK users), jumlah_sesi (tinyint), minggu_mulai (date), timestamps.
        Schema::create('target_mingguan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('jumlah_sesi')->default(3);
            $table->date('minggu_mulai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('target_mingguan');
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('latihan');
        Schema::dropIfExists('ulasan_mentor');
        Schema::dropIfExists('pengajuan_mentor');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('profil_mentor');
    }
};
