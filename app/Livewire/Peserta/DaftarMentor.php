<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\ProfilMentor;
use App\Models\PengajuanMentor;
use Illuminate\Support\Facades\Auth;

class DaftarMentor extends Component
{
    use WithPagination;

    public string $filterBidang = '';
    public string $urutan = 'rating_tertinggi'; // rating_tertinggi, terbanyak_dipilih, kuota_tersedia

    public function updatingFilterBidang(): void
    {
        $this->resetPage();
    }

    public function updatingUrutan(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $userId = Auth::id();

        // Ambil semua opsi bidang keahlian yang unik
        $bidangKeahlianList = ProfilMentor::distinct()->pluck('bidang_keahlian')->filter()->values();

        // Query mentor
        $query = User::where('role', 'mentor')
            ->with(['profilMentor'])
            ->withAvg('ulasanDiterima', 'rating')
            ->withCount([
                'ulasanDiterima',
                'pengajuanMasuk as murid_aktif_count' => function ($q) {
                    $q->where('status', 'aktif');
                }
            ]);

        // Filter bidang keahlian
        if (! empty($this->filterBidang)) {
            $query->whereHas('profilMentor', function ($q) {
                $q->where('bidang_keahlian', $this->filterBidang);
            });
        }

        // Urutan
        if ($this->urutan === 'rating_tertinggi') {
            $query->orderByDesc('ulasan_diterima_avg_rating');
        } elseif ($this->urutan === 'terbanyak_dipilih') {
            $query->orderByDesc('murid_aktif_count');
        } elseif ($this->urutan === 'kuota_tersedia') {
            $query->orderByRaw(
                '(COALESCE((SELECT kuota_maks FROM profil_mentor WHERE profil_mentor.user_id = users.id LIMIT 1), 5) - (SELECT COUNT(*) FROM pengajuan_mentor WHERE pengajuan_mentor.mentor_id = users.id AND pengajuan_mentor.status = ?)) DESC',
                ['aktif']
            );
        }

        $mentors = $query->paginate(12);

        // Ambil status pengajuan user saat ini terhadap para mentor
        $pengajuanSaya = PengajuanMentor::where('peserta_id', $userId)
            ->pluck('status', 'mentor_id')
            ->toArray();

        return view('livewire.peserta.daftar-mentor', [
            'mentors' => $mentors,
            'bidangKeahlianList' => $bidangKeahlianList,
            'pengajuanSaya' => $pengajuanSaya,
        ])->layout('layouts.app', ['title' => 'Daftar Mentor - SpeakUp']);
    }
}
