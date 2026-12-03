<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ProfilMentor;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use App\Models\UlasanMentor;
use App\Models\Latihan;
use App\Models\Feedback;
use App\Models\TargetMingguan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        // ==========================================
        // 1. DATA CONTOH MENTOR (3 Mentor Berbeda)
        // ==========================================

        // Mentor 1: Keahlian Storytelling & Pitching Bisnis
        $mentor1 = User::create([
            'nama' => 'Dr. Raditya Pratama, M.I.Kom',
            'email' => 'mentor.raditya@speakup.test',
            'password' => $defaultPassword,
            'role' => 'mentor',
        ]);
        ProfilMentor::create([
            'user_id' => $mentor1->id,
            'foto' => null,
            'bidang_keahlian' => 'Storytelling & Pitching',
            'pengalaman_tahun' => 8,
            'pendidikan' => 'Doktor Ilmu Komunikasi UI',
            'bio' => "Praktisi komunikasi publik dan pelatih TEDx Speaker dengan pengalaman 8 tahun. Fokus membantu pembicara membangun alur emosional dan persuasi panggung yang kuat.",
            'kuota_maks' => 4,
        ]);

        // Mentor 2: Keahlian Vokal & Artikulasi Panggung
        $mentor2 = User::create([
            'nama' => 'Nadia Sarah, S.Sn',
            'email' => 'mentor.nadia@speakup.test',
            'password' => $defaultPassword,
            'role' => 'mentor',
        ]);
        ProfilMentor::create([
            'user_id' => $mentor2->id,
            'foto' => null,
            'bidang_keahlian' => 'Olah Vokal & Artikulasi',
            'pengalaman_tahun' => 6,
            'pendidikan' => 'Sarjana Seni Pertunjukan ISI',
            'bio' => "Spesialis pelatih vokal, intonasi, pernapasan diafragma, dan artikulasi pembicara profesional serta pembawa acara televisi.",
            'kuota_maks' => 3,
        ]);

        // Mentor 3: Keahlian Presentasi Akademik & Debat
        $mentor3 = User::create([
            'nama' => 'Dimas Wicaksono, M.Pd',
            'email' => 'mentor.dimas@speakup.test',
            'password' => $defaultPassword,
            'role' => 'mentor',
        ]);
        ProfilMentor::create([
            'user_id' => $mentor3->id,
            'foto' => null,
            'bidang_keahlian' => 'Presentasi Ilmiah & Debat',
            'pengalaman_tahun' => 5,
            'pendidikan' => 'Magister Pendidikan Bahasa UGM',
            'bio' => "Juara debat nasional dan dosen tamu. Membimbing mahasiswa dan profesional menyusun argumen yang logis, tajam, dan memikat audiens formal.",
            'kuota_maks' => 5,
        ]);

        // ==========================================
        // 2. DATA CONTOH MATERI PER MENTOR
        // ==========================================

        // Materi Mentor 1
        $materi1A = Materi::create([
            'mentor_id' => $mentor1->id,
            'judul' => 'Teknik Pembuka Hook: 30 Detik Pertama yang Memukau',
            'topik' => 'Storytelling & Pitching',
            'target_durasi_detik' => 120,
            'isi' => "Pada sesi ini, Anda diminta membuka pidato dengan cerita personal singkat atau pertanyaan retoris yang mengejutkan. Sampaikan transisi yang mulus ke inti masalah.",
        ]);

        $materi1B = Materi::create([
            'mentor_id' => $mentor1->id,
            'judul' => 'Elevator Pitch Ide Startup dalam 60 Detik',
            'topik' => 'Storytelling & Pitching',
            'target_durasi_detik' => 60,
            'isi' => "Jelaskan problem, solusi unik Anda, target pasar, dan call to action dalam waktu singkat dengan tempo stabil dan percaya diri.",
        ]);

        // Materi Mentor 2
        $materi2A = Materi::create([
            'mentor_id' => $mentor2->id,
            'judul' => 'Latihan Intonasi Tegas dan Penekanan Kata Kunci',
            'topik' => 'Olah Vokal & Artikulasi',
            'target_durasi_detik' => 90,
            'isi' => "Fokuskan pada infleksi nada bicara Anda. Hindari nada datar (monoton). Berikan jeda strategis (pause) 2 detik sebelum kalimat penting.",
        ]);

        // Materi Mentor 3
        $materi3A = Materi::create([
            'mentor_id' => $mentor3->id,
            'judul' => 'Mempertahankan Argumen Terstruktur di Bawah Tekanan',
            'topik' => 'Presentasi Ilmiah & Debat',
            'target_durasi_detik' => 180,
            'isi' => "Gunakan formula Claim - Reason - Evidence - Link back (CREL). Sampaikan penolakan terhadap argumen lawan dengan bahasa diplomatis namun tegas.",
        ]);

        // ==========================================
        // 3. DATA CONTOH PESERTA (5 Peserta)
        // ==========================================

        $peserta1 = User::create([
            'nama' => 'Ahmad Fauzi',
            'email' => 'peserta.ahmad@speakup.test',
            'password' => $defaultPassword,
            'role' => 'peserta',
        ]);
        TargetMingguan::create([
            'peserta_id' => $peserta1->id,
            'jumlah_sesi' => 4,
            'minggu_mulai' => now()->startOfWeek(),
        ]);

        $peserta2 = User::create([
            'nama' => 'Siti Aisyah',
            'email' => 'peserta.siti@speakup.test',
            'password' => $defaultPassword,
            'role' => 'peserta',
        ]);
        TargetMingguan::create([
            'peserta_id' => $peserta2->id,
            'jumlah_sesi' => 3,
            'minggu_mulai' => now()->startOfWeek(),
        ]);

        $peserta3 = User::create([
            'nama' => 'Bima Perkasa',
            'email' => 'peserta.bima@speakup.test',
            'password' => $defaultPassword,
            'role' => 'peserta',
        ]);
        TargetMingguan::create([
            'peserta_id' => $peserta3->id,
            'jumlah_sesi' => 5,
            'minggu_mulai' => now()->startOfWeek(),
        ]);

        $peserta4 = User::create([
            'nama' => 'Citra Kirana',
            'email' => 'peserta.citra@speakup.test',
            'password' => $defaultPassword,
            'role' => 'peserta',
        ]);
        TargetMingguan::create([
            'peserta_id' => $peserta4->id,
            'jumlah_sesi' => 3,
            'minggu_mulai' => now()->startOfWeek(),
        ]);

        $peserta5 = User::create([
            'nama' => 'Eko Prasetyo',
            'email' => 'peserta.eko@speakup.test',
            'password' => $defaultPassword,
            'role' => 'peserta',
        ]);
        TargetMingguan::create([
            'peserta_id' => $peserta5->id,
            'jumlah_sesi' => 2,
            'minggu_mulai' => now()->startOfWeek(),
        ]);

        // ==========================================
        // 4. PENGAJUAN DENGAN BERBAGAI STATUS
        // ==========================================

        // Peserta 1 aktif dengan Mentor 1
        PengajuanMentor::create([
            'peserta_id' => $peserta1->id,
            'mentor_id' => $mentor1->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now()->subDays(10),
        ]);

        // Peserta 2 aktif dengan Mentor 1
        PengajuanMentor::create([
            'peserta_id' => $peserta2->id,
            'mentor_id' => $mentor1->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now()->subDays(7),
        ]);

        // Peserta 3 pending dengan Mentor 1 (pengajuan masuk yang bisa diuji)
        PengajuanMentor::create([
            'peserta_id' => $peserta3->id,
            'mentor_id' => $mentor1->id,
            'status' => 'pending',
            'tanggal_pengajuan' => now()->subDays(1),
        ]);

        // Peserta 4 ditolak oleh Mentor 1
        PengajuanMentor::create([
            'peserta_id' => $peserta4->id,
            'mentor_id' => $mentor1->id,
            'status' => 'ditolak',
            'tanggal_pengajuan' => now()->subDays(5),
        ]);

        // Peserta 5 aktif dengan Mentor 2
        PengajuanMentor::create([
            'peserta_id' => $peserta5->id,
            'mentor_id' => $mentor2->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now()->subDays(8),
        ]);

        // ==========================================
        // 5. ULASAN DARI PESERTA AKTIF KE MENTOR
        // ==========================================

        UlasanMentor::create([
            'peserta_id' => $peserta1->id,
            'mentor_id' => $mentor1->id,
            'rating' => 5,
            'komentar' => 'Bimbingan Dr. Raditya sangat praktis dan mengubah cara saya membuka presentasi. Sangat direkomendasikan!',
        ]);

        UlasanMentor::create([
            'peserta_id' => $peserta2->id,
            'mentor_id' => $mentor1->id,
            'rating' => 4,
            'komentar' => 'Materi hook pembuka sangat aplikatif, feedback yang diberikan detail sekali.',
        ]);

        UlasanMentor::create([
            'peserta_id' => $peserta5->id,
            'mentor_id' => $mentor2->id,
            'rating' => 5,
            'komentar' => 'Latihan pernapasan diafragma dari Kak Nadia langsung membuat suara saya lebih berbobot.',
        ]);

        // ==========================================
        // 6. LATIHAN CONTOH BESERTA FEEDBACK
        // ==========================================

        $latihan1 = Latihan::create([
            'peserta_id' => $peserta1->id,
            'materi_id' => $materi1A->id,
            'durasi_detik' => 115,
            'transkrip' => "Selamat pagi rekan-rekan semua. Bayangkan jika sebuah ide luar biasa yang Anda miliki tidak pernah didengar oleh siapa pun hanya karena Anda takut berdiri di depan panggung. Tiga tahun lalu, saya berada di posisi tersebut. Hari ini, saya akan membagikan 3 langkah sederhana bagaimana kita dapat mengubah rasa gugup menjadi energi persuasi yang memukau audiens.",
            'sumber' => 'suara',
            'skor' => 88,
            'kelebihan' => 'Pembukaan hook sangat emosional dan relevan dengan audiens. Struktur kalimat tertata rapi dan penutup memiliki ajakan yang jelas.',
            'saran' => [
                'Beri jeda sejenak (pause) setelah kalimat pertanyaan retoris.',
                'Variasikan tempo suara pada poin utama kedua.',
                'Tingkatkan kejelasan artikulasi pada kata-kata serapan.'
            ],
            'created_at' => now()->subDays(4),
        ]);

        Feedback::create([
            'latihan_id' => $latihan1->id,
            'mentor_id' => $mentor1->id,
            'catatan' => 'Luar biasa Ahmad! Pemilihan kata di 15 detik pertama langsung menarik perhatian. Pada sesi selanjutnya kita akan asah modulasi suara di tengah transisi poin.',
        ]);

        $latihan2 = Latihan::create([
            'peserta_id' => $peserta1->id,
            'materi_id' => $materi1B->id,
            'durasi_detik' => 58,
            'transkrip' => "Halo investor sekalian, kami memperkenalkan SpeakUp, platform bimbingan public speaking berbasis AI dan bimbingan mentor personal pertama di Indonesia. Masalah terbesar generasi muda saat ini adalah ketakutan bicara di depan umum. Dengan SpeakUp, peserta berlatih dengan Speech Recognition dan mendapat evaluasi instan. Kami mencari mitra strategis untuk memperluas jangkauan ke 50 kampus.",
            'sumber' => 'suara',
            'skor' => 92,
            'kelebihan' => 'Pitching sangat padat, to the point, dan memenuhi target durasi 60 detik dengan sempurna.',
            'saran' => [
                'Sebutkan traksi atau angka pencapaian singkat sebelum meminta pendanaan.',
                'Pertahankan kontak mata dan senyum ramah di akhir penawaran.'
            ],
            'created_at' => now()->subDays(2),
        ]);

        Feedback::create([
            'latihan_id' => $latihan2->id,
            'mentor_id' => $mentor1->id,
            'catatan' => 'Pitching ini siap dibawakan di depan juri kompetisi startup! Tempo dan keyakinan suaramu sangat meyakinkan.',
        ]);

        $latihan3 = Latihan::create([
            'peserta_id' => $peserta2->id,
            'materi_id' => $materi1A->id,
            'durasi_detik' => 130,
            'transkrip' => "Pernahkah Anda merasa jantung berdegup kencang saat nama Anda dipanggil ke podium? Saya sering mengalaminya. Hari ini saya belajar bahwa napas yang dalam dan persiapan matang adalah sahabat terbaik kita di atas panggung.",
            'sumber' => 'teks',
            'skor' => 80,
            'kelebihan' => 'Bahasa santai namun tetap lugas dan mudah dipahami.',
            'saran' => [
                'Perdalam contoh studi kasus agar lebih menyentuh emosi pendengar.',
                'Perhatikan kesesuaian target durasi latihan.'
            ],
            'created_at' => now()->subDay(),
        ]);
    }
}
