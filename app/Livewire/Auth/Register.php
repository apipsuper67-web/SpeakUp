<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\ProfilMentor;
use App\Models\TargetMingguan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class Register extends Component
{
    public string $nama = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'peserta';

    protected array $rules = [
        'nama' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'role' => ['required', 'in:peserta,mentor'],
    ];

    protected array $messages = [
        'nama.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email ini sudah terdaftar.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        'role.required' => 'Pilih peran Anda.',
        'role.in' => 'Peran yang dipilih tidak valid.',
    ];

    public function register()
    {
        $throttleKey = 'register|' . request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Terlalu banyak percobaan pendaftaran. Coba lagi dalam {$seconds} detik.");
            return;
        }

        $this->validate();
        RateLimiter::hit($throttleKey, 60);

        $user = DB::transaction(function () {
            $user = User::create([
                'nama' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
            ]);

            if ($this->role === 'mentor') {
                // Buat profil_mentor kosong sesuai aturan
                ProfilMentor::create([
                    'user_id' => $user->id,
                    'bidang_keahlian' => 'Public Speaking',
                    'pengalaman_tahun' => 1,
                    'pendidikan' => 'Sarjana Komunikasi',
                    'bio' => 'Mentor public speaking siap membimbing Anda menguasai panggung.',
                    'kuota_maks' => 5,
                ]);
            } else {
                // Buat target mingguan default untuk peserta
                TargetMingguan::create([
                    'peserta_id' => $user->id,
                    'jumlah_sesi' => 3,
                    'minggu_mulai' => now()->startOfWeek()->toDateString(),
                ]);
            }

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        if ($user->isMentor()) {
            return redirect()->route('mentor.dashboard');
        }

        return redirect()->route('peserta.beranda');
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('layouts.guest', ['title' => 'Daftar Akun Baru - SpeakUp']);
    }
}
