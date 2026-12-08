<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SesiVip;
use App\Models\ProfilMentor;
use App\Models\PengajuanMentor;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KelolaVip extends Component
{
    use WithPagination;

    public ?string $pesanSukses = null;
    public ?string $pesanError = null;

    public function konfirmasiSesi(int $id)
    {
        $this->pesanSukses = null;
        $this->pesanError = null;
        $mentorId = Auth::id();

        try {
            DB::transaction(function () use ($id, $mentorId) {
                $profil = ProfilMentor::where('user_id', $mentorId)->lockForUpdate()->firstOrFail();

                if (empty($profil->link_zoom_vip)) {
                    throw new \DomainException('Tautan ruang meeting (Zoom/Google Meet) belum diatur. Silakan lengkapi di halaman Profil Mentor terlebih dahulu.');
                }

                $sesi = SesiVip::where('id', $id)
                    ->where('mentor_id', $mentorId)
                    ->where('status', 'menunggu_konfirmasi')
                    ->lockForUpdate()
                    ->firstOrFail();

                $sesi->update([
                    'status' => 'terkonfirmasi',
                    'link_meeting' => $profil->link_zoom_vip,
                ]);

                // Aktifkan akses materi untuk peserta VIP bila kuota masih tersedia atau sudah aktif
                $sudahAktif = PengajuanMentor::where('peserta_id', $sesi->peserta_id)
                    ->where('mentor_id', $mentorId)
                    ->where('status', 'aktif')
                    ->exists();

                if (! $sudahAktif) {
                    $jumlahAktif = PengajuanMentor::where('mentor_id', $mentorId)
                        ->where('status', 'aktif')
                        ->count();

                    if ($jumlahAktif < $profil->kuota_maks) {
                        PengajuanMentor::updateOrCreate(
                            ['peserta_id' => $sesi->peserta_id, 'mentor_id' => $mentorId],
                            ['status' => 'aktif', 'tanggal_pengajuan' => now()]
                        );
                    }
                }
            });

            $this->pesanSukses = 'Sesi tatap muka VIP berhasil dikonfirmasi dan tautan Zoom telah diaktifkan untuk peserta!';
        } catch (\DomainException $e) {
            $this->pesanError = $e->getMessage();
        } catch (ModelNotFoundException) {
            $this->pesanError = 'Sesi VIP tidak ditemukan atau sudah diproses sebelumnya.';
        }
    }

    public function selesaikanSesi(int $id)
    {
        $this->pesanSukses = null;
        $this->pesanError = null;

        $updated = SesiVip::where('id', $id)
            ->where('mentor_id', Auth::id())
            ->where('status', 'terkonfirmasi')
            ->update(['status' => 'selesai']);

        if ($updated) {
            $this->pesanSukses = 'Sesi VIP telah ditandai selesai.';
        } else {
            $this->pesanError = 'Hanya sesi berstatus terkonfirmasi yang dapat ditandai selesai.';
        }
    }

    public function batalkanSesi(int $id)
    {
        $this->pesanSukses = null;
        $this->pesanError = null;

        $updated = SesiVip::where('id', $id)
            ->where('mentor_id', Auth::id())
            ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
            ->update(['status' => 'dibatalkan']);

        if ($updated) {
            $this->pesanSukses = 'Sesi VIP telah dibatalkan.';
        } else {
            $this->pesanError = 'Sesi tidak dapat dibatalkan pada status saat ini.';
        }
    }

    public function render()
    {
        $sesiList = SesiVip::where('mentor_id', Auth::id())
            ->with('peserta:id,nama,email')
            ->latest()
            ->paginate(10);

        $totalPendapatan = SesiVip::where('mentor_id', Auth::id())
            ->whereIn('status', ['terkonfirmasi', 'selesai'])
            ->sum('tarif');

        return view('livewire.mentor.kelola-vip', [
            'sesiList' => $sesiList,
            'totalPendapatan' => $totalPendapatan,
        ])->layout('layouts.app', ['title' => 'Kelola Sesi VIP Zoom - SpeakUp']);
    }
}
