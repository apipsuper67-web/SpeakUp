<?php

namespace Tests\Feature;

use App\Livewire\Peserta\Profil;
use App\Models\Latihan;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ProfilPesertaTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_dapat_mengakses_halaman_dan_menu_profil(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor', 'nama' => 'Coach Budi']);
        $peserta = User::factory()->create(['role' => 'peserta', 'nama' => 'Siti Aminah']);

        $materi = Materi::create([
            'mentor_id' => $mentor->id,
            'judul' => 'Teknik Pembukaan Pidato',
            'isi' => 'Panduan pembukaan pidato.',
            'topik' => 'Public Speaking',
            'target_durasi_detik' => 60,
        ]);

        Latihan::create([
            'peserta_id' => $peserta->id,
            'materi_id' => $materi->id,
            'durasi_detik' => 120,
            'transkrip' => 'Selamat pagi hadirin sekalian.',
            'sumber' => 'suara',
            'skor' => 88,
        ]);

        PengajuanMentor::create([
            'peserta_id' => $peserta->id,
            'mentor_id' => $mentor->id,
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->subWeek(),
        ]);

        // Menu Profil Saya tampil di sidebar peserta
        $this->actingAs($peserta)
            ->get(route('peserta.beranda'))
            ->assertStatus(200)
            ->assertSee('Profil Saya')
            ->assertSee(route('peserta.profil'));

        // Halaman Profil Peserta berjalan tanpa error dan menampilkan statistik & sertifikat
        $this->actingAs($peserta)
            ->get(route('peserta.profil'))
            ->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertSee('Coach Budi')
            ->assertSee('Lihat Sertifikat');
    }

    public function test_guest_dan_mentor_tidak_bisa_mengakses_profil_peserta(): void
    {
        $this->get(route('peserta.profil'))->assertRedirect(route('login'));

        $mentor = User::factory()->create(['role' => 'mentor']);
        $this->actingAs($mentor)
            ->get(route('peserta.profil'))
            ->assertStatus(403);
    }

    public function test_peserta_dapat_memperbarui_nama_dan_email_dengan_validasi(): void
    {
        $pesertaLain = User::factory()->create([
            'role' => 'peserta',
            'email' => 'terpakai@speakup.test',
        ]);

        $peserta = User::factory()->create([
            'role' => 'peserta',
            'nama' => 'Nama Lama',
            'email' => 'lama@speakup.test',
        ]);

        $this->actingAs($peserta);

        // Gagal jika email sudah dipakai akun lain (termasuk huruf kapital)
        Livewire::test(Profil::class)
            ->set('nama', 'Nama Baru')
            ->set('email', '  TERPAKAI@SpeakUp.test ')
            ->call('simpanProfil')
            ->assertHasErrors(['email']);

        // Berhasil memperbarui nama dan email
        Livewire::test(Profil::class)
            ->set('nama', '  Rizky Pratama  ')
            ->set('email', '  RIZKY.BARU@SpeakUp.test ')
            ->call('simpanProfil')
            ->assertHasNoErrors()
            ->assertSet('pesanProfil', 'Profil Anda berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $peserta->id,
            'nama' => 'Rizky Pratama',
            'email' => 'rizky.baru@speakup.test',
        ]);
    }

    public function test_peserta_dapat_mengganti_kata_sandi_dengan_aman(): void
    {
        $peserta = User::factory()->create([
            'role' => 'peserta',
            'password' => Hash::make('PasswordLama123'),
        ]);

        $this->actingAs($peserta);

        // Gagal jika kata sandi lama salah
        Livewire::test(Profil::class)
            ->set('passwordLama', 'SalahPassword')
            ->set('passwordBaru', 'PasswordBaru456')
            ->set('passwordBaru_confirmation', 'PasswordBaru456')
            ->call('gantiPassword')
            ->assertHasErrors(['passwordLama']);

        // Berhasil jika kata sandi lama benar dan konfirmasi cocok
        Livewire::test(Profil::class)
            ->set('passwordLama', 'PasswordLama123')
            ->set('passwordBaru', 'PasswordBaru456')
            ->set('passwordBaru_confirmation', 'PasswordBaru456')
            ->call('gantiPassword')
            ->assertHasNoErrors()
            ->assertSet('pesanPassword', 'Kata sandi berhasil diganti.')
            ->assertSet('passwordLama', '')
            ->assertSet('passwordBaru', '')
            ->assertSet('passwordBaru_confirmation', '');

        $this->assertTrue(Hash::check('PasswordBaru456', $peserta->fresh()->password));
    }
}
