<?php

namespace App\Livewire\Mentor;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class KelolaMateri extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $materiId = null;
    public string $judul = '';
    public string $isi = '';
    public string $topik = '';
    public int $targetDurasiDetik = 120; // Default 2 menit

    public bool $isEditing = false;
    public bool $isCreating = false;
    public ?string $pesanSukses = null;

    protected array $rules = [
        'judul' => ['required', 'string', 'max:255'],
        'isi' => ['required', 'string'],
        'topik' => ['required', 'string', 'max:100'],
        'targetDurasiDetik' => ['required', 'integer', 'min:30', 'max:3600'],
    ];

    protected array $messages = [
        'judul.required' => 'Judul materi wajib diisi.',
        'isi.required' => 'Isi / panduan materi wajib diisi.',
        'topik.required' => 'Topik materi wajib diisi.',
        'targetDurasiDetik.required' => 'Target durasi wajib ditentukan.',
        'targetDurasiDetik.min' => 'Target durasi minimal 30 detik.',
    ];

    public function buatBaru()
    {
        $this->reset(['materiId', 'judul', 'isi', 'topik']);
        $this->targetDurasiDetik = 120;
        $this->isCreating = true;
        $this->isEditing = false;
        $this->pesanSukses = null;
    }

    public function edit(int $id)
    {
        $materi = Materi::where('id', $id)
            ->where('mentor_id', Auth::id())
            ->firstOrFail();

        $this->materiId = $materi->id;
        $this->judul = $materi->judul;
        $this->isi = $materi->isi;
        $this->topik = $materi->topik;
        $this->targetDurasiDetik = $materi->target_durasi_detik;

        $this->isEditing = true;
        $this->isCreating = false;
        $this->pesanSukses = null;
    }

    public function batal()
    {
        $this->reset(['materiId', 'judul', 'isi', 'topik']);
        $this->targetDurasiDetik = 120;
        $this->resetValidation();
        $this->isCreating = false;
        $this->isEditing = false;
    }

    public function simpan()
    {
        $this->validate();

        $mentorId = Auth::id();

        if ($this->isEditing && $this->materiId) {
            $materi = Materi::where('id', $this->materiId)
                ->where('mentor_id', $mentorId)
                ->firstOrFail();

            $materi->update([
                'judul' => $this->judul,
                'isi' => $this->isi,
                'topik' => $this->topik,
                'target_durasi_detik' => $this->targetDurasiDetik,
            ]);

            $this->pesanSukses = 'Materi berhasil diperbarui.';
        } else {
            Materi::create([
                'mentor_id' => $mentorId,
                'judul' => $this->judul,
                'isi' => $this->isi,
                'topik' => $this->topik,
                'target_durasi_detik' => $this->targetDurasiDetik,
            ]);

            $this->pesanSukses = 'Materi baru berhasil diterbitkan.';
        }

        $this->batal();
    }

    public function hapus(int $id)
    {
        $materi = Materi::where('id', $id)
            ->where('mentor_id', Auth::id())
            ->firstOrFail();

        $materi->delete();

        $this->pesanSukses = 'Materi latihan berhasil dihapus.';
    }

    public function render()
    {
        $materiList = Materi::where('mentor_id', Auth::id())
            ->withCount('latihan')
            ->latest()
            ->paginate(12);

        return view('livewire.mentor.kelola-materi', [
            'materiList' => $materiList,
        ])->layout('layouts.app', ['title' => 'Kelola Materi Latihan - SpeakUp']);
    }
}
