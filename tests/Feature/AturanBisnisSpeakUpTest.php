<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\ProfilMentor;
use App\Models\PengajuanMentor;
use App\Models\UlasanMentor;
use Livewire\Livewire;
use App\Livewire\Mentor\PengajuanMasuk;
use App\Livewire\Peserta\BeriUlasan;
use App\Livewire\Peserta\DetailMentor;

class AturanBisnisSpeakUpTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test: Kuota mentor dicek saat peserta mengajukan diri.
     * Jika kuota sudah penuh, tolak dengan pesan error.
     */
    public function test_peserta_tidak_bisa_mengajukan_diri_jika_kuota_mentor_penuh()
    {
        // Buat mentor dengan kuota maksimal 1
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Mentor Kuota Penuh']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Public Speaking',
            'pengalaman_tahun' => 5,
            'pendidikan' => 'Sarjana',
            'bio' => 'Mentor Bio',
            'kuota_maks' => 1,
        ]);

        // Sudah ada 1 murid yang statusnya aktif
        $peserta1 = User::factory()->create(['role' => 'peserta', 'nama' => 'Peserta Aktif']);
        PengajuanMentor::create([
            'peserta_id' => $peserta1->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        // Peserta 2 mencoba mengajukan diri
        $peserta2 = User::factory()->create(['role' => 'peserta', 'nama' => 'Peserta Baru']);
        $this->actingAs($peserta2);

        Livewire::test(DetailMentor::class, ['id' => $mentor->id])
            ->call('ajukanMentor')
            ->assertSet('pesanError', 'Kuota mentor sudah penuh.');

        $this->assertDatabaseMissing('pengajuan_mentor', [
            'peserta_id' => $peserta2->id,
            'mentor_id' => $mentor->id,
        ]);
    }

    /**
     * Test: Mentor tidak bisa menerima pengajuan melebihi kuota (lockForUpdate & DB transaction).
     */
    public function test_mentor_mencegah_penerimaan_jika_kuota_maks_tercapai()
    {
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Mentor Test']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Public Speaking',
            'pengalaman_tahun' => 3,
            'pendidikan' => 'S1',
            'bio' => 'Bio',
            'kuota_maks' => 1,
        ]);

        // Murid 1 aktif memenuhi kuota
        $peserta1 = User::factory()->create(['role' => 'peserta']);
        PengajuanMentor::create([
            'peserta_id' => $peserta1->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        // Murid 2 pending
        $peserta2 = User::factory()->create(['role' => 'peserta']);
        $pengajuanPending = PengajuanMentor::create([
            'peserta_id' => $peserta2->id,
            'mentor_id' => $mentor->id,
            'status' => 'pending',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($mentor);

        // Mentor mencoba menerima pengajuan murid 2
        Livewire::test(PengajuanMasuk::class)
            ->call('terimaPengajuan', $pengajuanPending->id)
            ->assertSet('pesanError', 'Kuota mentor sudah penuh. Tidak dapat menerima pengajuan baru.');

        // Status murid 2 tetap pending
        $this->assertDatabaseHas('pengajuan_mentor', [
            'id' => $pengajuanPending->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test: Ulasan hanya boleh dibuat jika ada pengajuan dengan status aktif atau selesai.
     */
    public function test_peserta_hanya_bisa_memberi_ulasan_jika_status_aktif_atau_selesai()
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Public Speaking',
            'pengalaman_tahun' => 2,
            'pendidikan' => 'S1',
            'kuota_maks' => 5,
        ]);

        // Kasus 1: Peserta tanpa pengajuan (atau status pending) ditolak akses ulasannya (403)
        $pesertaPending = User::factory()->create(['role' => 'peserta']);
        PengajuanMentor::create([
            'peserta_id' => $pesertaPending->id,
            'mentor_id' => $mentor->id,
            'status' => 'pending',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($pesertaPending);
        Livewire::test(BeriUlasan::class, ['id' => $mentor->id])
            ->assertStatus(403);

        // Kasus 2: Peserta dengan status aktif diizinkan dan ulasan tersimpan
        $pesertaAktif = User::factory()->create(['role' => 'peserta']);
        PengajuanMentor::create([
            'peserta_id' => $pesertaAktif->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($pesertaAktif);
        Livewire::test(BeriUlasan::class, ['id' => $mentor->id])
            ->set('rating', 5)
            ->set('komentar', 'Mentor sangat inspiratif dan detail!')
            ->call('simpanUlasan')
            ->assertSet('pesanSukses', 'Terima kasih! Ulasan Anda berhasil disimpan.');

        $this->assertDatabaseHas('ulasan_mentor', [
            'peserta_id' => $pesertaAktif->id,
            'mentor_id' => $mentor->id,
            'rating' => 5,
        ]);
    }

    /**
     * Test: Keamanan IDOR — peserta lain tidak bisa mengakses audio rekaman latihan milik peserta A.
     */
    public function test_peserta_lain_ditolak_mengakses_audio_latihan_orang_lain()
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $materi = \App\Models\Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Materi Privat',
            'isi' => 'Panduan latihan',
            'topik' => 'Storytelling',
            'target_durasi_detik' => 60,
        ]);

        $pesertaA = User::factory()->create(['role' => 'peserta']);
        $pesertaB = User::factory()->create(['role' => 'peserta']);

        $latihanA = \App\Models\Latihan::create([
            'peserta_id' => $pesertaA->id,
            'materi_id' => $materi->id,
            'durasi_detik' => 30,
            'transkrip' => 'Rekaman pribadi peserta A.',
            'audio_rekaman' => 'rekaman-suara/sample.webm',
            'sumber' => 'suara',
        ]);

        // Peserta B mencoba mengakses audio Peserta A -> WAJIB 403 Forbidden
        $this->actingAs($pesertaB)
            ->get(route('audio.stream', $latihanA->id))
            ->assertStatus(403);
    }

    /**
     * Test BUG-01: Soft-delete materi yang memiliki riwayat latihan tidak menyebabkan crash HTTP 500.
     */
    public function test_soft_delete_materi_tidak_menyebabkan_crash_pada_halaman_peserta_dan_mentor()
    {
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Mentor SoftDelete']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Public Speaking',
            'pengalaman_tahun' => 3,
            'pendidikan' => 'S1',
            'kuota_maks' => 5,
        ]);

        $peserta = User::factory()->create(['role' => 'peserta', 'nama' => 'Peserta SoftDelete']);
        PengajuanMentor::create([
            'peserta_id' => $peserta->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        $materi = \App\Models\Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Materi Akan Dihapus',
            'isi' => 'Isi panduan materi.',
            'topik' => 'Pitching',
            'target_durasi_detik' => 90,
        ]);

        $latihan = \App\Models\Latihan::create([
            'peserta_id' => $peserta->id,
            'materi_id' => $materi->id,
            'durasi_detik' => 60,
            'transkrip' => 'Transkrip latihan sebelum materi dihapus.',
            'sumber' => 'teks',
            'skor' => 88,
        ]);

        // Mentor menghapus materi (soft delete)
        $materi->delete();

        // Seluruh halaman peserta tetap 200 OK
        $this->actingAs($peserta)->get(route('peserta.beranda'))->assertStatus(200);
        $this->actingAs($peserta)->get(route('peserta.riwayat'))->assertStatus(200);
        $this->actingAs($peserta)->get(route('peserta.hasil-latihan', $latihan->id))->assertStatus(200);

        // Seluruh halaman mentor tetap 200 OK
        $this->actingAs($mentor)->get(route('mentor.dashboard'))->assertStatus(200);
        $this->actingAs($mentor)->get(route('mentor.murid-aktif'))->assertStatus(200);
        $this->actingAs($mentor)->get(route('mentor.detail-latihan', $latihan->id))->assertStatus(200);
    }

    /**
     * Test BUG-04: Grafik progres menampilkan 15 sesi TERBARU dalam urutan kronologis.
     */
    public function test_grafik_progres_menampilkan_15_sesi_terbaru_secara_kronologis()
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $peserta = User::factory()->create(['role' => 'peserta']);
        $materi = \App\Models\Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Materi Progres',
            'isi' => 'Panduan',
            'topik' => 'Presentasi',
            'target_durasi_detik' => 60,
        ]);

        // Buat 20 sesi dengan skor 61..80
        for ($i = 1; $i <= 20; $i++) {
            $lat = \App\Models\Latihan::create([
                'peserta_id' => $peserta->id,
                'materi_id' => $materi->id,
                'durasi_detik' => 45,
                'transkrip' => "Latihan sesi ke-{$i} untuk menguji grafik progres.",
                'sumber' => 'teks',
                'skor' => 60 + $i,
            ]);
            $lat->created_at = now()->subDays(21 - $i);
            $lat->save();
        }

        $this->actingAs($peserta);
        Livewire::test(\App\Livewire\Peserta\Progres::class)
            ->assertViewHas('chartScores', range(66, 80));
    }

    /**
     * Test lifecycle bimbingan: mentor tandai selesai membuka kuota, peserta bisa batal pending & ajukan ulang jika ditolak.
     */
    public function test_lifecycle_bimbingan_selesai_batal_dan_ajukan_ulang()
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Storytelling',
            'pengalaman_tahun' => 4,
            'pendidikan' => 'S1',
            'kuota_maks' => 1,
        ]);

        $peserta1 = User::factory()->create(['role' => 'peserta']);
        $pengajuan1 = PengajuanMentor::create([
            'peserta_id' => $peserta1->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now(),
        ]);

        // Mentor menandai bimbingan peserta1 selesai -> kuota terbuka kembali
        $this->actingAs($mentor);
        Livewire::test(\App\Livewire\Mentor\MuridAktif::class)
            ->call('selesaikanBimbingan', $pengajuan1->id);

        $this->assertDatabaseHas('pengajuan_mentor', [
            'id' => $pengajuan1->id,
            'status' => 'selesai',
        ]);

        // Peserta2 yang sebelumnya ditolak kini bisa mengajukan ulang
        $peserta2 = User::factory()->create(['role' => 'peserta']);
        $pengajuan2 = PengajuanMentor::create([
            'peserta_id' => $peserta2->id,
            'mentor_id' => $mentor->id,
            'status' => 'ditolak',
            'tanggal_pengajuan' => now()->subDay(),
        ]);

        $this->actingAs($peserta2);
        Livewire::test(DetailMentor::class, ['id' => $mentor->id])
            ->call('ajukanMentor')
            ->assertSet('pesanError', null);

        $this->assertDatabaseHas('pengajuan_mentor', [
            'id' => $pengajuan2->id,
            'status' => 'pending',
        ]);

        // Peserta2 membatalkan pengajuan pending
        Livewire::test(\App\Livewire\Peserta\MentorSaya::class)
            ->call('batalkanPengajuan', $pengajuan2->id);

        $this->assertDatabaseMissing('pengajuan_mentor', [
            'id' => $pengajuan2->id,
        ]);
    }
}
