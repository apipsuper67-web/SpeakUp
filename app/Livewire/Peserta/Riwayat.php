<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Latihan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Riwayat extends Component
{
    use WithPagination;

    public string $filterTanggalMulai = '';
    public string $filterTanggalSelesai = '';

    public function updatingFilterTanggalMulai()
    {
        $this->resetPage();
    }

    public function updatingFilterTanggalSelesai()
    {
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->filterTanggalMulai = '';
        $this->filterTanggalSelesai = '';
        $this->resetPage();
    }

    public function render()
    {
        $pesertaId = Auth::id();

        $query = Latihan::where('peserta_id', $pesertaId)
            ->with(['materi.mentor', 'feedback']);

        if (! empty($this->filterTanggalMulai)) {
            try {
                $query->where('created_at', '>=', Carbon::parse($this->filterTanggalMulai)->startOfDay());
            } catch (\Throwable) {
            }
        }

        if (! empty($this->filterTanggalSelesai)) {
            try {
                $query->where('created_at', '<=', Carbon::parse($this->filterTanggalSelesai)->endOfDay());
            } catch (\Throwable) {
            }
        }

        $riwayatLatihan = $query->latest()->paginate(10);

        return view('livewire.peserta.riwayat', [
            'riwayatLatihan' => $riwayatLatihan,
        ])->layout('layouts.app', ['title' => 'Riwayat Latihan - SpeakUp']);
    }
}
