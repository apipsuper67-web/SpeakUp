<?php

namespace App\Livewire\Mentor;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ProfilMentor;
use Illuminate\Support\Facades\Auth;

class Profil extends Component
{
    use WithFileUploads;

    public string $bidangKeahlian = '';
    public int $pengalamanTahun = 0;
    public string $pendidikan = '';
    public string $bio = '';
    public int $kuotaMaks = 5;
    public string $noWa = '';
    public int $tarifVip = 150000;
    public string $linkZoomVip = '';
    public string $jadwalVip = '';

    public $fotoBaru;
    public ?string $fotoLama = null;

    public $qrisBaru;
    public ?string $qrisLama = null;

    public ?string $pesanSukses = null;

    protected array $rules = [
        'bidangKeahlian' => ['required', 'string', 'max:255'],
        'pengalamanTahun' => ['required', 'integer', 'min:0', 'max:100'],
        'pendidikan' => ['required', 'string', 'max:255'],
        'bio' => ['required', 'string', 'max:2000'],
        'kuotaMaks' => ['required', 'integer', 'min:1', 'max:50'],
        'noWa' => ['nullable', 'string', 'max:25'],
        'tarifVip' => ['required', 'integer', 'min:0'],
        'linkZoomVip' => ['nullable', 'url:https', 'max:500'],
        'jadwalVip' => ['nullable', 'string', 'max:255'],
        'fotoBaru' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'qrisBaru' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ];

    public function mount()
    {
        $user = Auth::user();
        $profil = ProfilMentor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'bidang_keahlian' => 'Public Speaking',
                'pengalaman_tahun' => 1,
                'pendidikan' => 'Sarjana',
                'bio' => 'Mentor public speaking siap membimbing Anda.',
                'kuota_maks' => 5,
                'no_wa' => '081234567890',
                'tarif_vip' => 150000,
                'link_zoom_vip' => 'https://zoom.us/j/speakup-mentor',
                'jadwal_vip' => 'Senin - Jumat (19.00 - 21.00 WIB)',
                'foto_qris' => null,
            ]
        );

        $this->bidangKeahlian = $profil->bidang_keahlian;
        $this->pengalamanTahun = $profil->pengalaman_tahun;
        $this->pendidikan = $profil->pendidikan;
        $this->bio = $profil->bio ?? '';
        $this->kuotaMaks = $profil->kuota_maks;
        $this->noWa = $profil->no_wa ?? '';
        $this->tarifVip = $profil->tarif_vip ?? 150000;
        $this->linkZoomVip = $profil->link_zoom_vip ?? '';
        $this->jadwalVip = $profil->jadwal_vip ?? '';
        $this->fotoLama = $profil->foto;
        $this->qrisLama = $profil->foto_qris;
    }

    public function simpanProfil()
    {
        $this->validate();

        $user = Auth::user();
        $profil = ProfilMentor::where('user_id', $user->id)->firstOrFail();

        $dataUpdate = [
            'bidang_keahlian' => $this->bidangKeahlian,
            'pengalaman_tahun' => $this->pengalamanTahun,
            'pendidikan' => $this->pendidikan,
            'bio' => $this->bio,
            'kuota_maks' => $this->kuotaMaks,
            'no_wa' => $this->noWa,
            'tarif_vip' => $this->tarifVip,
            'link_zoom_vip' => $this->linkZoomVip,
            'jadwal_vip' => $this->jadwalVip,
        ];

        if ($this->fotoBaru) {
            $path = $this->fotoBaru->store('mentor-photos', 'public');
            $dataUpdate['foto'] = $path;
            $this->fotoLama = $path;
        }

        if ($this->qrisBaru) {
            $qrisPath = $this->qrisBaru->store('mentor-qris', 'public');
            $dataUpdate['foto_qris'] = $qrisPath;
            $this->qrisLama = $qrisPath;
        }

        $profil->update($dataUpdate);

        $this->pesanSukses = 'Profil, QRIS pembayaran instan, dan paket VIP Zoom berhasil disimpan!';
    }

    public function render()
    {
        return view('livewire.mentor.profil')
            ->layout('layouts.app', ['title' => 'Pengaturan Profil, QRIS & VIP Mentor']);
    }
}
