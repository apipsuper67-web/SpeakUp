<?php

namespace App\Livewire\Mentor;

use Livewire\Attributes\Locked;
use Livewire\Component;
use App\Models\Latihan;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class DetailLatihan extends Component
{
    #[Locked]
    public int $latihanId;
    public string $catatan = '';
    public ?string $pesanSukses = null;

    protected array $rules = [
        'catatan' => ['required', 'string', 'min:5', 'max:2000'],
    ];

    protected array $messages = [
        'catatan.required' => 'Catatan feedback wajib diisi.',
        'catatan.min' => 'Catatan feedback minimal 5 karakter.',
    ];

    public function mount(int $id)
    {
        $this->latihanId = $id;

        $latihan = Latihan::with('materi')->findOrFail($this->latihanId);

        if ($latihan->materi?->mentor_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda bukan pemilik materi latihan ini.');
        }

        $existingFeedback = Feedback::where('latihan_id', $this->latihanId)
            ->where('mentor_id', Auth::id())
            ->first();

        if ($existingFeedback) {
            $this->catatan = $existingFeedback->catatan;
        }
    }

    public function simpanFeedback()
    {
        $this->validate();

        $mentorId = Auth::id();
        $latihan = Latihan::with('materi')->findOrFail($this->latihanId);

        if ($latihan->materi?->mentor_id !== $mentorId) {
            abort(403, 'Akses feedback ditolak.');
        }

        Feedback::updateOrCreate(
            ['latihan_id' => $this->latihanId, 'mentor_id' => $mentorId],
            ['catatan' => $this->catatan]
        );

        $this->pesanSukses = 'Feedback mentor berhasil disimpan dan dapat langsung dilihat oleh murid.';
    }

    public function render()
    {
        $latihan = Latihan::with(['peserta', 'materi', 'feedback.mentor'])
            ->whereHas('materi', fn ($q) => $q->withTrashed()->where('mentor_id', Auth::id()))
            ->findOrFail($this->latihanId);

        $namaPeserta = $latihan->peserta?->nama ?? 'Peserta';

        return view('livewire.mentor.detail-latihan', [
            'latihan' => $latihan,
        ])->layout('layouts.app', ['title' => "Evaluasi Latihan: {$namaPeserta}"]);
    }
}
