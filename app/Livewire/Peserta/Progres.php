<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use App\Models\Latihan;
use Illuminate\Support\Facades\Auth;

class Progres extends Component
{
    public function render()
    {
        $pesertaId = Auth::id();

        // Gabungkan 3 agregasi dalam 1 query SQL
        $stats = Latihan::where('peserta_id', $pesertaId)
            ->selectRaw('COUNT(*) as total_latihan, AVG(skor) as rata_skor, AVG(durasi_detik) as rata_durasi')
            ->first();

        $totalLatihan = (int) ($stats->total_latihan ?? 0);
        $rataRataSkor = $stats && $stats->rata_skor !== null ? round((float) $stats->rata_skor, 1) : null;
        $rataRataDurasi = $stats && $stats->rata_durasi !== null ? (int) round((float) $stats->rata_durasi) : 0;

        $skorHistory = Latihan::where('peserta_id', $pesertaId)
            ->whereNotNull('skor')
            ->latest('created_at')
            ->latest('id')
            ->take(15)
            ->get(['skor', 'created_at'])
            ->reverse()
            ->values();

        $chartLabels = $skorHistory->map(fn ($item) => $item->created_at->format('d/m H:i'))->toArray();
        $chartScores = $skorHistory->map(fn ($item) => $item->skor)->toArray();

        return view('livewire.peserta.progres', [
            'totalLatihan' => $totalLatihan,
            'rataRataSkor' => $rataRataSkor,
            'rataRataDurasi' => $rataRataDurasi,
            'chartLabels' => $chartLabels,
            'chartScores' => $chartScores,
        ])->layout('layouts.app', ['title' => 'Grafik Progres - SpeakUp']);
    }
}
