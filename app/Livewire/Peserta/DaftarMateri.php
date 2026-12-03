<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use Illuminate\Support\Facades\Auth;

class DaftarMateri extends Component
{
    use WithPagination;

    public string $cari = '';
    public string $filterTopik = '';

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTopik(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $pesertaId = Auth::id();

        // Aturan bisnis: peserta hanya boleh melihat materi dari mentor yang statusnya aktif dengannya
        $activeMentorIds = PengajuanMentor::where('peserta_id', $pesertaId)
            ->where('status', 'aktif')
            ->pluck('mentor_id')
            ->toArray();

        $topikList = Materi::whereIn('mentor_id', $activeMentorIds)
            ->distinct()
            ->pluck('topik')
            ->filter()
            ->values();

        $query = Materi::whereIn('mentor_id', $activeMentorIds)
            ->with(['mentor.profilMentor'])
            ->withCount('latihan');

        if (! empty($this->cari)) {
            $query->where('judul', 'like', '%' . $this->cari . '%');
        }

        if (! empty($this->filterTopik)) {
            $query->where('topik', $this->filterTopik);
        }

        $materiList = $query->latest()->paginate(12);

        return view('livewire.peserta.daftar-materi', [
            'materiList' => $materiList,
            'topikList' => $topikList,
            'hasActiveMentor' => ! empty($activeMentorIds),
        ])->layout('layouts.app', ['title' => 'Materi Bimbingan - SpeakUp']);
    }
}
