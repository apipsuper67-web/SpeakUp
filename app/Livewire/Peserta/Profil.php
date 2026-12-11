<?php

namespace App\Livewire\Peserta;

use App\Models\Latihan;
use App\Models\PengajuanMentor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Profil extends Component
{
    public string $nama = '';
    public string $email = '';

    public string $passwordLama = '';
    public string $passwordBaru = '';
    public string $passwordBaru_confirmation = '';

    public ?string $pesanProfil = null;
    public ?string $pesanPassword = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->nama = $user->nama;
        $this->email = $user->email;
    }

    public function simpanProfil(): void
    {
        $this->pesanProfil = null;
        $user = Auth::user();

        $this->nama = trim($this->nama);
        $this->email = strtolower(trim($this->email));

        $this->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 karakter.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
        ]);

        $user->update([
            'nama' => $this->nama,
            'email' => $this->email,
        ]);

        $this->pesanProfil = 'Profil Anda berhasil diperbarui.';
    }

    public function gantiPassword(): void
    {
        $this->pesanPassword = null;
        $user = Auth::user();

        $throttleKey = 'ganti-password|' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);
            $this->addError('passwordLama', "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik.");
            return;
        }

        $this->validate([
            'passwordLama' => ['required', 'string'],
            'passwordBaru' => ['required', 'string', 'min:8', 'confirmed', 'different:passwordLama'],
        ], [
            'passwordLama.required' => 'Kata sandi lama wajib diisi.',
            'passwordBaru.required' => 'Kata sandi baru wajib diisi.',
            'passwordBaru.min' => 'Kata sandi baru minimal 8 karakter.',
            'passwordBaru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'passwordBaru.different' => 'Kata sandi baru harus berbeda dari kata sandi lama.',
        ]);

        if (! Hash::check($this->passwordLama, $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('passwordLama', 'Kata sandi lama yang Anda masukkan salah.');
            return;
        }

        RateLimiter::clear($throttleKey);

        $user->update([
            'password' => Hash::make($this->passwordBaru),
        ]);

        $sessionHashKey = 'password_hash_' . Auth::getDefaultDriver();
        if (session()->has($sessionHashKey)) {
            session()->put([$sessionHashKey => $user->getAuthPassword()]);
        }

        $this->reset(['passwordLama', 'passwordBaru', 'passwordBaru_confirmation']);
        $this->pesanPassword = 'Kata sandi berhasil diganti.';
    }

    public function render()
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId);

        $stats = Latihan::where('peserta_id', $userId)
            ->selectRaw('COUNT(*) as total_latihan, AVG(skor) as rata_skor, SUM(durasi_detik) as total_durasi')
            ->first();

        $jumlahMentorAktif = PengajuanMentor::where('peserta_id', $userId)
            ->where('status', 'aktif')
            ->count();

        $sertifikatList = PengajuanMentor::where('peserta_id', $userId)
            ->where('status', 'selesai')
            ->with('mentor:id,nama')
            ->latest('updated_at')
            ->get();

        return view('livewire.peserta.profil', [
            'user' => $user,
            'totalLatihan' => (int) ($stats->total_latihan ?? 0),
            'rataSkor' => isset($stats->rata_skor) ? round((float) $stats->rata_skor, 1) : null,
            'totalMenit' => (int) round(((int) ($stats->total_durasi ?? 0)) / 60),
            'jumlahMentorAktif' => $jumlahMentorAktif,
            'sertifikatList' => $sertifikatList,
        ])->layout('layouts.app', ['title' => 'Profil Saya - SpeakUp']);
    }
}
