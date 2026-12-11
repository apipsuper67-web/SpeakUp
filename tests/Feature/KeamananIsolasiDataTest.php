<?php

namespace Tests\Feature;

use App\Livewire\Mentor\DetailLatihan;
use App\Livewire\Mentor\KelolaMateri;
use App\Livewire\Peserta\DetailMentor;
use App\Livewire\Peserta\HasilLatihan;
use App\Livewire\Peserta\Latihan as LatihanPage;
use App\Livewire\Peserta\MentorSaya;
use App\Models\Latihan;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use App\Models\ProfilMentor;
use App\Models\SesiVip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KeamananIsolasiDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_lain_tidak_bisa_mencuri_hasil_latihan_audio_dan_bukti_vip(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Public Speaking',
            'pengalaman_tahun' => 4,
            'pendidikan' => 'S1',
            'kuota_maks' => 5,
            'link_zoom_vip' => 'https://zoom.us/j/123456789',
            'foto_qris' => 'mentor-qris/sample.png',
        ]);

        $materi = Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Materi Rahasia',
            'isi' => 'Panduan latihan privat.',
            'topik' => 'Storytelling',
            'target_durasi_detik' => 60,
        ]);

        $pesertaA = User::factory()->create(['role' => 'peserta']);
        $pesertaB = User::factory()->create(['role' => 'peserta']);

        $pengajuanA = PengajuanMentor::create([
            'peserta_id' => $pesertaA->id,
            'mentor_id' => $mentor->id,
            'status' => 'pending',
            'tanggal_pengajuan' => now(),
        ]);

        $latihanA = Latihan::create([
            'peserta_id' => $pesertaA->id,
            'materi_id' => $materi->id,
            'durasi_detik' => 45,
            'transkrip' => 'Transkrip sangat rahasia milik peserta A.',
            'audio_rekaman' => 'rekaman-suara/private-a.webm',
            'sumber' => 'suara',
            'skor' => 90,
        ]);

        $sesiVipA = SesiVip::create([
            'peserta_id' => $pesertaA->id,
            'mentor_id' => $mentor->id,
            'tarif' => 150000,
            'jadwal_sesi' => now()->addDays(2),
            'status' => 'menunggu_konfirmasi',
            'bukti_bayar' => 'bukti-bayar-vip/struk-a.png',
        ]);

        $this->actingAs($pesertaB);

        // 1. Tidak bisa buka hasil latihan Peserta A
        Livewire::test(HasilLatihan::class, ['id' => $latihanA->id])
            ->assertStatus(403);

        // 2. Tidak bisa stream audio Peserta A
        $this->get(route('audio.stream', $latihanA->id))->assertStatus(403);

        // 3. Tidak bisa lihat bukti transfer QRIS Peserta A
        $this->get(route('vip.bukti', $sesiVipA->id))->assertStatus(403);

        // 4. Tidak bisa akses materi mentor tanpa status bimbingan aktif
        Livewire::test(LatihanPage::class, ['id' => $materi->id])
            ->assertStatus(403);

        // 5. Tidak bisa membatalkan pengajuan atau sesi VIP milik Peserta A
        Livewire::test(MentorSaya::class)
            ->call('batalkanPengajuan', $pengajuanA->id);
        $this->assertDatabaseHas('pengajuan_mentor', ['id' => $pengajuanA->id, 'status' => 'pending']);

        Livewire::test(DetailMentor::class, ['id' => $mentor->id])
            ->call('batalkanSesiVip', $sesiVipA->id);
        $this->assertDatabaseHas('sesi_vip', ['id' => $sesiVipA->id, 'status' => 'menunggu_konfirmasi']);
    }

    public function test_mentor_lain_tidak_bisa_mengakses_data_murid_dan_materi_mentor_lain(): void
    {
        $mentorA = User::factory()->create(['role' => 'mentor']);
        $mentorB = User::factory()->create(['role' => 'mentor']);
        $peserta = User::factory()->create(['role' => 'peserta']);

        $materiA = Materi::create([
            'mentor_id' => $mentorA->id,
            'judul' => 'Materi Mentor A',
            'isi' => 'Konten milik Mentor A.',
            'topik' => 'Pitching',
            'target_durasi_detik' => 60,
        ]);

        $latihan = Latihan::create([
            'peserta_id' => $peserta->id,
            'materi_id' => $materiA->id,
            'durasi_detik' => 50,
            'transkrip' => 'Transkrip latihan murid Mentor A.',
            'audio_rekaman' => 'rekaman-suara/murid-a.webm',
            'sumber' => 'suara',
        ]);

        $sesiVipA = SesiVip::create([
            'peserta_id' => $peserta->id,
            'mentor_id' => $mentorA->id,
            'tarif' => 150000,
            'jadwal_sesi' => now()->addDays(2),
            'status' => 'menunggu_konfirmasi',
            'bukti_bayar' => 'bukti-bayar-vip/struk-mentor-a.png',
        ]);

        $this->actingAs($mentorB);

        // Mentor B ditolak mengakses latihan, audio, bukti VIP, dan hapus materi Mentor A
        Livewire::test(DetailLatihan::class, ['id' => $latihan->id])->assertStatus(403);
        $this->get(route('audio.stream', $latihan->id))->assertStatus(403);
        $this->get(route('vip.bukti', $sesiVipA->id))->assertStatus(403);

        Livewire::test(KelolaMateri::class)
            ->call('hapus', $materiA->id)
            ->assertStatus(404);
    }

    public function test_rbac_dan_security_headers_aktif_untuk_mencegah_kebocoran_data(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);
        $mentor = User::factory()->create(['role' => 'mentor']);

        // Peserta ditolak ke portal mentor
        $this->actingAs($peserta)
            ->get(route('mentor.dashboard'))
            ->assertStatus(403);

        // Mentor ditolak ke portal peserta
        $this->actingAs($mentor)
            ->get(route('peserta.beranda'))
            ->assertStatus(403);

        // Security headers & no-store cache control aktif pada halaman terautentikasi
        $response = $this->actingAs($peserta)->get(route('peserta.beranda'));
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_sertifikat_hanya_bisa_diakses_peserta_pemilik_yang_status_selesai(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Coach Raka']);
        ProfilMentor::create([
            'user_id' => $mentor->id,
            'bidang_keahlian' => 'Storytelling & Pitching',
            'pengalaman_tahun' => 5,
            'pendidikan' => 'S1 Komunikasi',
            'kuota_maks' => 5,
        ]);

        $pesertaSelesai = User::factory()->create(['role' => 'peserta', 'nama' => 'Alya Putri']);
        $pesertaAktif = User::factory()->create(['role' => 'peserta', 'nama' => 'Bima Sakti']);

        $pengajuanSelesai = PengajuanMentor::create([
            'peserta_id' => $pesertaSelesai->id,
            'mentor_id' => $mentor->id,
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->subWeeks(2),
        ]);

        $pengajuanAktif = PengajuanMentor::create([
            'peserta_id' => $pesertaAktif->id,
            'mentor_id' => $mentor->id,
            'status' => 'aktif',
            'tanggal_pengajuan' => now()->subDay(),
        ]);

        // Pemilik berstatus selesai dapat mengakses sertifikat dengan nama platform & mentor
        $this->actingAs($pesertaSelesai)
            ->get(route('peserta.sertifikat', $pengajuanSelesai->id))
            ->assertStatus(200)
            ->assertSee('SpeakUp')
            ->assertSee('Alya Putri')
            ->assertSee('Coach Raka');

        // Peserta lain (IDOR) ditolak 403
        $this->actingAs($pesertaAktif)
            ->get(route('peserta.sertifikat', $pengajuanSelesai->id))
            ->assertStatus(403);

        // Pemilik yang masih status aktif (belum selesai) ditolak 403
        $this->actingAs($pesertaAktif)
            ->get(route('peserta.sertifikat', $pengajuanAktif->id))
            ->assertStatus(403);
    }
}
