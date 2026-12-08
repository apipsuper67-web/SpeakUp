<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use App\Models\PengajuanMentor;
use App\Models\Latihan;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $mentorId = Auth::id();

        // 1. Jumlah murid aktif
        $jumlahMuridAktif = PengajuanMentor::where('mentor_id', $mentorId)
            ->where('status', 'aktif')
            ->count();

        // 2. Jumlah pengajuan pending
        $jumlahPengajuanPending = PengajuanMentor::where('mentor_id', $mentorId)
            ->where('status', 'pending')
            ->count();

        // 3. Latihan terbaru dari murid (termasuk materi yang sudah di-soft-delete agar riwayat tetap aman)
        $materiIds = Materi::withTrashed()->where('mentor_id', $mentorId)->pluck('id');

        $latihanTerbaru = Latihan::whereIn('materi_id', $materiIds)
            ->with(['peserta:id,nama', 'materi', 'feedback'])
            ->latest()
            ->take(6)
            ->get();

        $kuotaMaks = Auth::user()->profilMentor?->kuota_maks ?? 5;

        return view('livewire.mentor.dashboard', [
            'jumlahMuridAktif' => $jumlahMuridAktif,
            'jumlahPengajuanPending' => $jumlahPengajuanPending,
            'latihanTerbaru' => $latihanTerbaru,
            'kuotaMaks' => $kuotaMaks,
        ])->layout('layouts.app', ['title' => 'Dashboard Mentor - SpeakUp']);
    }
}
