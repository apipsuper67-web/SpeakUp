<?php

namespace App\Livewire\Peserta;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Materi;
use App\Models\Latihan as ModelLatihan;
use App\Models\PengajuanMentor;
use App\Services\AnalisisLatihanService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class Latihan extends Component
{
    use WithFileUploads;

    #[Locked]
    public int $materiId;
    public string $transkrip = '';
    public int $durasiDetik = 0;
    public string $sumber = 'teks'; // 'teks' atau 'suara'
    public $audioFile; // Rekaman suara dari MediaRecorder
    public bool $isAnalyzing = false;
    public ?string $pesanError = null;

    protected array $rules = [
        'transkrip' => ['required', 'string', 'min:10', 'max:15000'],
        'durasiDetik' => ['required', 'integer', 'min:1', 'max:7200'],
        'sumber' => ['required', 'in:teks,suara'],
        'audioFile' => [
            'nullable',
            'file',
            'mimetypes:audio/webm,video/webm,audio/ogg,audio/mpeg,audio/mp4,audio/wav',
            'max:20480',
        ],
    ];

    protected array $messages = [
        'transkrip.required' => 'Transkrip latihan tidak boleh kosong.',
        'transkrip.min' => 'Transkrip latihan minimal 10 karakter.',
        'transkrip.max' => 'Transkrip latihan maksimal 15.000 karakter.',
        'durasiDetik.min' => 'Durasi latihan harus lebih dari 0 detik.',
        'audioFile.mimetypes' => 'Format rekaman audio tidak didukung.',
    ];

    public function mount(int $id)
    {
        $this->materiId = $id;
        $pesertaId = Auth::id();

        $materi = Materi::findOrFail($this->materiId);

        $isActive = PengajuanMentor::where('peserta_id', $pesertaId)
            ->where('mentor_id', $materi->mentor_id)
            ->where('status', 'aktif')
            ->exists();

        if (! $isActive) {
            abort(403, 'Anda belum memiliki akses bimbingan aktif dengan mentor pembuat materi ini.');
        }
    }

    public function simpanLatihan(AnalisisLatihanService $aiService)
    {
        $this->validate();
        $this->pesanError = null;

        $pesertaId = Auth::id();
        $throttleKey = 'latihan-ai|' . $pesertaId;

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->pesanError = "Terlalu banyak pengiriman latihan. Silakan coba lagi dalam {$seconds} detik.";
            return;
        }

        $materi = Materi::findOrFail($this->materiId);

        $isActive = PengajuanMentor::where('peserta_id', $pesertaId)
            ->where('mentor_id', $materi->mentor_id)
            ->where('status', 'aktif')
            ->exists();

        if (! $isActive) {
            abort(403, 'Akses tidak diizinkan.');
        }

        RateLimiter::hit($throttleKey, 60);

        try {
            $this->isAnalyzing = true;

            // Simpan file audio ke disk privat 'local'
            $audioPath = null;
            if ($this->audioFile) {
                $audioPath = $this->audioFile->store('rekaman-suara', 'local');
            }

            $analisisResult = $aiService->analisis($this->transkrip, $materi->topik);

            $skor = null;
            $kelebihan = null;
            $saran = null;

            if ($analisisResult['sukses'] && ! empty($analisisResult['data'])) {
                $skor = $analisisResult['data']['skor'] ?? null;
                $kelebihan = $analisisResult['data']['kelebihan'] ?? null;
                $saran = $analisisResult['data']['saran'] ?? null;
            }

            $latihan = ModelLatihan::create([
                'peserta_id' => $pesertaId,
                'materi_id' => $this->materiId,
                'durasi_detik' => $this->durasiDetik,
                'transkrip' => $this->transkrip,
                'audio_rekaman' => $audioPath,
                'sumber' => $this->sumber,
                'skor' => $skor,
                'kelebihan' => $kelebihan,
                'saran' => $saran,
            ]);

            return redirect()->route('peserta.hasil-latihan', $latihan->id);
        } finally {
            $this->isAnalyzing = false;
        }
    }

    public function render()
    {
        $materi = Materi::with('mentor')->findOrFail($this->materiId);

        return view('livewire.peserta.latihan', [
            'materi' => $materi,
        ])->layout('layouts.app', ['title' => "Latihan: {$materi->judul}"]);
    }
}
