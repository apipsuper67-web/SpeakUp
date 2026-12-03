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
}
