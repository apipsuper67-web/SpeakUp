<?php

namespace App\Livewire\Peserta;

use Livewire\Attributes\Locked;
use Livewire\Component;
use App\Models\User;
use App\Models\PengajuanMentor;
use App\Models\UlasanMentor;
use Illuminate\Support\Facades\Auth;

class BeriUlasan extends Component
{
    #[Locked]
    public int $mentorId;
    public int $rating = 5;
    public string $komentar = '';
    public ?string $pesanSukses = null;

    protected array $rules = [
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'komentar' => ['nullable', 'string', 'max:1000'],
    ];

    protected array $messages = [
        'rating.required' => 'Pilih rating bintang 1 sampai 5.',
        'rating.min' => 'Rating minimal 1 bintang.',
        'rating.max' => 'Rating maksimal 5 bintang.',
        'komentar.max' => 'Komentar maksimal 1000 karakter.',
    ];

    public function mount(int $id)
    {
        $this->mentorId = $id;

        // Validasi di server: hanya boleh dibuat jika ada pengajuan dengan status aktif atau selesai
        $pesertaId = Auth::id();
        $pengajuan = PengajuanMentor::where('peserta_id', $pesertaId)
            ->where('mentor_id', $this->mentorId)
            ->whereIn('status', ['aktif', 'selesai'])
            ->first();

        if (! $pengajuan) {
            abort(403, 'Anda hanya dapat memberikan ulasan kepada mentor dengan status bimbingan aktif atau selesai.');
        }

        // Cek jika sudah pernah memberi ulasan
        $existing = UlasanMentor::where('peserta_id', $pesertaId)
            ->where('mentor_id', $this->mentorId)
            ->first();

        if ($existing) {
            $this->rating = $existing->rating;
            $this->komentar = $existing->komentar ?? '';
        }
    }

    public function simpanUlasan()
    {
        $this->validate();

        $pesertaId = Auth::id();

        // Validasi ulang di server
        $pengajuan = PengajuanMentor::where('peserta_id', $pesertaId)
            ->where('mentor_id', $this->mentorId)
            ->whereIn('status', ['aktif', 'selesai'])
            ->first();

        if (! $pengajuan) {
            abort(403, 'Akses ulasan ditolak.');
        }

        // Satu peserta hanya boleh memberi satu ulasan per mentor (update or create)
        UlasanMentor::updateOrCreate(
            ['peserta_id' => $pesertaId, 'mentor_id' => $this->mentorId],
            [
                'rating' => $this->rating,
                'komentar' => $this->komentar,
            ]
        );

        $this->pesanSukses = 'Terima kasih! Ulasan Anda berhasil disimpan.';
    }

    public function render()
    {
        $mentor = User::where('id', $this->mentorId)
            ->where('role', 'mentor')
            ->with('profilMentor')
            ->firstOrFail();

        return view('livewire.peserta.beri-ulasan', [
            'mentor' => $mentor,
        ])->layout('layouts.app', ['title' => "Beri Ulasan - {$mentor->nama}"]);
    }
}
