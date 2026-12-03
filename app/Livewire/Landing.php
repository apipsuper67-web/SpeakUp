<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Materi;

class Landing extends Component
{
    public function render()
    {
        $totalMentor = User::where('role', 'mentor')->count();
        $totalPeserta = User::where('role', 'peserta')->count();
        $totalMateri = Materi::count();

        // Ambil contoh 3 mentor unggulan dengan ulasan
        $mentors = User::where('role', 'mentor')
            ->with('profilMentor')
            ->withAvg('ulasanDiterima', 'rating')
            ->withCount('ulasanDiterima')
            ->take(3)
            ->get();

        return view('livewire.landing', [
            'totalMentor' => $totalMentor,
            'totalPeserta' => $totalPeserta,
            'totalMateri' => $totalMateri,
            'mentors' => $mentors,
        ])->layout('layouts.guest', ['title' => 'SpeakUp - Kuasai Panggung Public Speaking Bersama Mentor Terbaik']);
    }
}
