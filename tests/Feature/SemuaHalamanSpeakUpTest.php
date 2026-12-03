<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\ProfilMentor;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use App\Models\Latihan;
use App\Models\TargetMingguan;
use App\Models\SesiVip;

class SemuaHalamanSpeakUpTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_publik_peserta_dan_mentor_berjalan_tanpa_error(): void
    {
        // 1. Halaman Publik / Guest
        $this->get(route('landing'))->assertStatus(200);
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);

        // Siapkan data contoh
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Mentor Uji']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Storytelling',
            'pengalaman_tahun' => 5,
            'pendidikan' => 'S1 Komunikasi',
            'bio' => 'Bio mentor uji',
            'kuota_maks' => 5,
            'no_wa' => '081234567890',
            'tarif_vip' => 100000,
            'link_zoom_vip' => 'https://zoom.us/j/123456',
            'jadwal_vip' => 'Sabtu 19.00 WIB',
        ]);

        $materi = Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Materi Uji',
            'isi' => 'Isi panduan materi uji',
            'topik' => 'Storytelling',
            'target_durasi_detik' => 60,
        ]);

        $peserta = User::factory()->create(['role' => 'peserta', 'nama' => 'Peserta Uji']);
        TargetMingguan::create([
            'peserta_id' => $peserta->id,
            'jumlah_sesi' => 3,
            'minggu_mulai' => now()->startOfWeek()->toDateString(),
        ]);

        PengajuanMentor::create([
            'peserta_id' => $peserta->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        $latihan = Latihan::create([
            'peserta_id' => $peserta->id,
            'materi_id' => $materi->id,
            'durasi_detik' => 45,
            'transkrip' => 'Halo semua ini adalah transkrip latihan uji coba.',
            'sumber' => 'suara',
            'skor' => 85,
            'kelebihan' => 'Bagus dan jelas',
            'saran' => ['Saran 1', 'Saran 2', 'Saran 3'],
        ]);

        SesiVip::create([
            'peserta_id' => $peserta->id,
            'mentor_id' => $mentor->id,
            'tarif' => 100000,
            'jadwal_sesi' => now()->addDay(),
            'status' => 'terkonfirmasi',
            'link_meeting' => 'https://zoom.us/j/123456',
        ]);

        // 2. Semua halaman Peserta
        $this->actingAs($peserta);
        $this->get(route('peserta.beranda'))->assertStatus(200);
        $this->get(route('peserta.daftar-mentor'))->assertStatus(200);
        $this->get(route('peserta.detail-mentor', $mentor->id))->assertStatus(200);
        $this->get(route('peserta.mentor-saya'))->assertStatus(200);
        $this->get(route('peserta.beri-ulasan', $mentor->id))->assertStatus(200);
        $this->get(route('peserta.daftar-materi'))->assertStatus(200);
        $this->get(route('peserta.latihan', $materi->id))->assertStatus(200);
        $this->get(route('peserta.hasil-latihan', $latihan->id))->assertStatus(200);
        $this->get(route('peserta.riwayat'))->assertStatus(200);
        $this->get(route('peserta.progres'))->assertStatus(200);

        // 3. Semua halaman Mentor
        $this->actingAs($mentor);
        $this->get(route('mentor.dashboard'))->assertStatus(200);
        $this->get(route('mentor.profil'))->assertStatus(200);
        $this->get(route('mentor.pengajuan-masuk'))->assertStatus(200);
        $this->get(route('mentor.murid-aktif'))->assertStatus(200);
        $this->get(route('mentor.kelola-materi'))->assertStatus(200);
        $this->get(route('mentor.kelola-vip'))->assertStatus(200);
        $this->get(route('mentor.detail-latihan', $latihan->id))->assertStatus(200);
    }
}
