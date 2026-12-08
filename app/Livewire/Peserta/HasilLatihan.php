<?php

namespace App\Livewire\Peserta;

use Livewire\Attributes\Locked;
use Livewire\Component;
use App\Models\Latihan;
use App\Services\AnalisisLatihanService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class HasilLatihan extends Component
{
    #[Locked]
    public int $latihanId;
    public ?string $pesanAnalisis = null;

    public function mount(int $id)
    {
        $this->latihanId = $id;

        $latihan = Latihan::findOrFail($this->latihanId);

        if ($latihan->peserta_id !== Auth::id()) {
            abort(403, 'Akses latihan ditolak.');
        }
    }

    public function analisisUlang(AnalisisLatihanService $aiService)
    {
        $this->pesanAnalisis = null;

        $throttleKey = 'analisis-ulang|' . Auth::id();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->pesanAnalisis = "Terlalu banyak percobaan analisis ulang. Coba lagi dalam {$seconds} detik.";
            return;
        }

        $latihan = Latihan::with('materi')
            ->where('peserta_id', Auth::id())
            ->findOrFail($this->latihanId);

        if ($latihan->skor !== null) {
            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $result = $aiService->analisis($latihan->transkrip, $latihan->materi?->topik ?? 'Public Speaking');

        if ($result['sukses'] && ! empty($result['data'])) {
            $latihan->update([
                'skor' => $result['data']['skor'],
                'kelebihan' => $result['data']['kelebihan'],
                'saran' => $result['data']['saran'],
            ]);
            $this->pesanAnalisis = 'Analisis Gemini AI berhasil dimuat!';
        } else {
            $this->pesanAnalisis = $result['pesan'] ?? 'Analisis belum tersedia, coba lagi nanti.';
        }
    }

    public function render()
    {
        $latihan = Latihan::with(['materi.mentor', 'feedback.mentor.profilMentor'])
            ->where('peserta_id', Auth::id())
            ->findOrFail($this->latihanId);

        $judulMateri = $latihan->materi?->judul ?? 'Materi Dihapus';

        return view('livewire.peserta.hasil-latihan', [
            'latihan' => $latihan,
        ])->layout('layouts.app', ['title' => "Hasil Evaluasi: {$judulMateri}"]);
    }
}
