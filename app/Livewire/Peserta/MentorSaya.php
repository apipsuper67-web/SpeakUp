<?php

namespace App\Livewire\Peserta;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PengajuanMentor;
use Illuminate\Support\Facades\Auth;

class MentorSaya extends Component
{
    use WithPagination;

    public function render()
    {
        $pengajuanList = PengajuanMentor::where('peserta_id', Auth::id())
            ->with(['mentor:id,nama', 'mentor.profilMentor:id,user_id,foto,bidang_keahlian'])
            ->latest()
            ->paginate(10);

        return view('livewire.peserta.mentor-saya', [
            'pengajuanList' => $pengajuanList,
        ])->layout('layouts.app', ['title' => 'Mentor Saya - SpeakUp']);
    }
}
