<?php

namespace App\Livewire\Peserta;

use App\Models\Latihan;
use App\Models\Materi;
use App\Models\PengajuanMentor;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Sertifikat extends Component
{
    #[Locked]
    public int $pengajuanId;

    public function mount(int $pengajuan): void
    {
        $this->pengajuanId = $pengajuan;

        $record = PengajuanMentor::findOrFail($this->pengajuanId);

        if ($record->peserta_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki izin mengakses sertifikat peserta lain.');
        }

        if ($record->status !== 'selesai') {
            abort(403, 'Sertifikat hanya tersedia setelah mentor menandai bimbingan selesai.');
        }
    }

    public function render()
    {
        $pengajuan = PengajuanMentor::with(['peserta:id,nama', 'mentor:id,nama', 'mentor.profilMentor:id,user_id,bidang_keahlian,pendidikan'])
            ->where('id', $this->pengajuanId)
            ->where('peserta_id', Auth::id())
            ->where('status', 'selesai')
            ->firstOrFail();

        $materiIds = Materi::withTrashed()
            ->where('mentor_id', $pengajuan->mentor_id)
            ->pluck('id');

        $stats = Latihan::where('peserta_id', Auth::id())
            ->whereIn('materi_id', $materiIds)
            ->selectRaw('COUNT(*) as total_sesi, AVG(skor) as rata_skor')
            ->first();

        $nomorSertifikat = sprintf(
            'SPK-%s-%05d',
            $pengajuan->updated_at->format('Y'),
            $pengajuan->id
        );

        return view('livewire.peserta.sertifikat', [
            'pengajuan' => $pengajuan,
            'totalSesi' => (int) ($stats->total_sesi ?? 0),
            'rataSkor' => isset($stats->rata_skor) ? round((float) $stats->rata_skor, 1) : null,
            'nomorSertifikat' => $nomorSertifikat,
        ])->layout('layouts.app', ['title' => 'Sertifikat Kelulusan - SpeakUp']);
    }
}
