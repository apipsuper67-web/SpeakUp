<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\PengajuanMentor;
use App\Models\Latihan;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class MuridAktif extends Component
{
    public ?string $pesanSukses = null;

    public function selesaikanBimbingan(int $pengajuanId): void
    {
        $pengajuan = PengajuanMentor::where('id', $pengajuanId)
            ->where('mentor_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (! $pengajuan) {
            return;
        }

        $pengajuan->update(['status' => 'selesai']);
        $this->pesanSukses = 'Status bimbingan murid telah ditandai selesai. Slot kuota bimbingan Anda kini tersedia kembali.';
    }

    public function render()
    {
        $mentorId = Auth::id();

        $pengajuanAktif = PengajuanMentor::where('mentor_id', $mentorId)
            ->where('status', 'aktif')
            ->with(['peserta:id,nama,email'])
            ->get();

        $materiIds = Materi::withTrashed()->where('mentor_id', $mentorId)->pluck('id');
        $pesertaIds = $pengajuanAktif->pluck('peserta_id');

        // 1 query agregasi untuk semua murid (hilangkan 4N+1 query)
        $statsByPeserta = Latihan::whereIn('peserta_id', $pesertaIds)
            ->whereIn('materi_id', $materiIds)
            ->selectRaw('peserta_id, COUNT(*) as total_sesi, AVG(skor) as rata_skor, MAX(id) as latest_id')
            ->groupBy('peserta_id')
            ->get()
            ->keyBy('peserta_id');

        // 1 query untuk latihan terbaru + eager load materi (termasuk yang di-soft-delete)
        $latestIds = $statsByPeserta->pluck('latest_id')->filter();
        $latestLatihanByPeserta = Latihan::with(['materi' => fn ($q) => $q->withTrashed()->select('id', 'judul')])
            ->whereIn('id', $latestIds)
            ->get()
            ->keyBy('peserta_id');

        $muridList = $pengajuanAktif->map(function ($p) use ($statsByPeserta, $latestLatihanByPeserta) {
            $stat = $statsByPeserta->get($p->peserta_id);

            return [
                'pengajuan_id' => $p->id,
                'peserta' => $p->peserta,
                'tanggal_aktif' => $p->updated_at,
                'total_sesi' => (int) ($stat->total_sesi ?? 0),
                'rata_skor' => isset($stat->rata_skor) ? round((float) $stat->rata_skor, 1) : null,
                'latihan_terbaru' => $latestLatihanByPeserta->get($p->peserta_id),
            ];
        });

        return view('livewire.mentor.murid-aktif', [
            'muridList' => $muridList,
        ])->layout('layouts.app', ['title' => 'Murid Aktif - SpeakUp']);
    }
}
