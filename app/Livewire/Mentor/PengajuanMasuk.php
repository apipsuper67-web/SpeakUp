<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\PengajuanMentor;
use App\Models\ProfilMentor;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PengajuanMasuk extends Component
{
    public ?string $pesanSukses = null;
    public ?string $pesanError = null;

    public function terimaPengajuan(int $pengajuanId)
    {
        $this->pesanSukses = null;
        $this->pesanError = null;
        $mentorId = Auth::id();

        try {
            DB::transaction(function () use ($pengajuanId, $mentorId) {
                $profil = ProfilMentor::where('user_id', $mentorId)->lockForUpdate()->firstOrFail();

                $jumlahAktif = PengajuanMentor::where('mentor_id', $mentorId)
                    ->where('status', 'aktif')
                    ->count();

                if ($jumlahAktif >= $profil->kuota_maks) {
                    throw new \DomainException('Kuota mentor sudah penuh. Tidak dapat menerima pengajuan baru.');
                }

                $pengajuan = PengajuanMentor::where('id', $pengajuanId)
                    ->where('mentor_id', $mentorId)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->firstOrFail();

                $pengajuan->update([
                    'status' => 'aktif',
                ]);
            });

            $this->pesanSukses = 'Pengajuan murid berhasil diterima. Status kini aktif.';
        } catch (\DomainException $e) {
            $this->pesanError = $e->getMessage();
        } catch (ModelNotFoundException) {
            $this->pesanError = 'Pengajuan tidak ditemukan atau sudah diproses sebelumnya.';
        } catch (\Throwable $e) {
            Log::error('Gagal memproses penerimaan pengajuan mentor', ['error' => $e->getMessage()]);
            $this->pesanError = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
    }

    public function tolakPengajuan(int $pengajuanId)
    {
        $this->pesanSukses = null;
        $this->pesanError = null;
        $mentorId = Auth::id();

        try {
            $pengajuan = PengajuanMentor::where('id', $pengajuanId)
                ->where('mentor_id', $mentorId)
                ->where('status', 'pending')
                ->firstOrFail();

            $pengajuan->update([
                'status' => 'ditolak',
            ]);

            $this->pesanSukses = 'Pengajuan murid telah ditolak.';
        } catch (ModelNotFoundException) {
            $this->pesanError = 'Pengajuan tidak ditemukan atau sudah diproses sebelumnya.';
        }
    }

    public function render()
    {
        $mentorId = Auth::id();

        $pengajuanList = PengajuanMentor::where('mentor_id', $mentorId)
            ->where('status', 'pending')
            ->with(['peserta:id,nama,email'])
            ->latest()
            ->get();

        $profil = ProfilMentor::where('user_id', $mentorId)->first();
        $jumlahAktif = PengajuanMentor::where('mentor_id', $mentorId)
            ->where('status', 'aktif')
            ->count();

        $kuotaMaks = $profil?->kuota_maks ?? 5;
        $sisaKuota = max(0, $kuotaMaks - $jumlahAktif);

        return view('livewire.mentor.pengajuan-masuk', [
            'pengajuanList' => $pengajuanList,
            'jumlahAktif' => $jumlahAktif,
            'kuotaMaks' => $kuotaMaks,
            'sisaKuota' => $sisaKuota,
        ])->layout('layouts.app', ['title' => 'Pengajuan Masuk - SpeakUp']);
    }
}
