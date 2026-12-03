<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use App\Models\Latihan;
use App\Models\PengajuanMentor;
use App\Models\TargetMingguan;
use Illuminate\Support\Facades\Auth;

class Beranda extends Component
{
    public function render()
    {
        $user = Auth::user();
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        // Latihan minggu ini
        $latihanMingguIni = Latihan::where('peserta_id', $user->id)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();

        // Target mingguan (konsisten pakai format tanggal YYYY-MM-DD)
        $target = TargetMingguan::where('peserta_id', $user->id)
            ->whereDate('minggu_mulai', $startOfWeek->toDateString())
            ->first();

        if (! $target) {
            $target = TargetMingguan::create([
                'peserta_id' => $user->id,
                'minggu_mulai' => $startOfWeek->toDateString(),
                'jumlah_sesi' => 3,
            ]);
        }

        // Mentor aktif
        $mentorAktif = PengajuanMentor::where('peserta_id', $user->id)
            ->where('status', 'aktif')
            ->with(['mentor.profilMentor'])
            ->get();

        // Latihan terakhir
        $latihanTerakhir = Latihan::where('peserta_id', $user->id)
            ->with('materi')
            ->latest()
            ->take(5)
            ->get();

        // Rata-rata skor keseluruhan
        $rataRataSkor = Latihan::where('peserta_id', $user->id)
            ->whereNotNull('skor')
            ->avg('skor');

        return view('livewire.peserta.beranda', [
            'latihanMingguIni' => $latihanMingguIni,
            'target' => $target,
            'mentorAktif' => $mentorAktif,
            'latihanTerakhir' => $latihanTerakhir,
            'rataRataSkor' => $rataRataSkor ? round($rataRataSkor, 1) : null,
        ])->layout('layouts.app', ['title' => 'Beranda Peserta - SpeakUp']);
    }
}
