<?php

namespace App\Livewire\Peserta;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use App\Models\PengajuanMentor;
use App\Models\SesiVip;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class DetailMentor extends Component
{
    use WithFileUploads;

    #[Locked]
    public int $mentorId;
    public ?string $pesanSukses = null;
    public ?string $pesanError = null;

    // Form Booking Sesi VIP Zoom + QRIS
    public string $jadwalPilihan = '';
    public string $catatanSesi = '';
    public $buktiTransfer;
    public bool $bukaModalVip = false;
    public int $langkahBayar = 1; // 1: Info & Jadwal, 2: Scan QRIS & Konfirmasi

    protected array $rules = [
        'jadwalPilihan' => ['required', 'date', 'after:now'],
        'catatanSesi' => ['nullable', 'string', 'max:500'],
        'buktiTransfer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    ];

    protected array $messages = [
        'jadwalPilihan.required' => 'Pilih tanggal dan jam sesi tatap muka.',
        'jadwalPilihan.after' => 'Jadwal harus di waktu yang akan datang.',
        'buktiTransfer.required' => 'Wajib mengunggah bukti pembayaran QRIS sebelum menyelesaikan pendaftaran.',
        'buktiTransfer.image' => 'File bukti transfer harus berupa gambar (JPG/PNG/WebP).',
        'buktiTransfer.max' => 'Ukuran file bukti maksimal 5MB.',
    ];

    public function mount(int $id)
    {
        $this->mentorId = $id;
        $this->jadwalPilihan = now()->addDay()->setHour(19)->setMinute(0)->format('Y-m-d\TH:i');
    }

    public function ajukanMentor()
    {
        $this->pesanSukses = null;
        $this->pesanError = null;
        $pesertaId = Auth::id();

        $rateKey = 'ajukan-mentor:' . $pesertaId;
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $detik = RateLimiter::availableIn($rateKey);
            $this->pesanError = "Terlalu banyak permintaan pengajuan. Silakan coba lagi dalam {$detik} detik.";
            return;
        }
        RateLimiter::hit($rateKey, 60);

        $mentor = User::where('id', $this->mentorId)
            ->where('role', 'mentor')
            ->with('profilMentor')
            ->firstOrFail();

        try {
            DB::transaction(function () use ($pesertaId, $mentor) {
                $existing = PengajuanMentor::where('peserta_id', $pesertaId)
                    ->where('mentor_id', $this->mentorId)
                    ->lockForUpdate()
                    ->first();

                if ($existing && $existing->status !== 'ditolak') {
                    throw new \DomainException("Anda sudah pernah mengajukan diri ke mentor ini dengan status: {$existing->status}.");
                }

                $kuotaMaks = $mentor->profilMentor?->kuota_maks ?? 5;
                $muridAktifCount = PengajuanMentor::where('mentor_id', $this->mentorId)
                    ->where('status', 'aktif')
                    ->count();

                if ($muridAktifCount >= $kuotaMaks) {
                    throw new \DomainException('Kuota mentor sudah penuh.');
                }

                if ($existing && $existing->status === 'ditolak') {
                    $existing->update([
                        'status' => 'pending',
                        'tanggal_pengajuan' => now(),
                    ]);
                } else {
                    PengajuanMentor::create([
                        'peserta_id' => $pesertaId,
                        'mentor_id' => $this->mentorId,
                        'status' => 'pending',
                        'tanggal_pengajuan' => now(),
                    ]);
                }
            });

            $this->pesanSukses = 'Pengajuan bimbingan berhasil dikirim. Menunggu konfirmasi dari mentor.';
        } catch (\DomainException $e) {
            $this->pesanError = $e->getMessage();
        } catch (UniqueConstraintViolationException) {
            $this->pesanError = 'Pengajuan Anda sudah tercatat sebelumnya.';
        }
    }

    public function lanjutKePembayaran()
    {
        $this->validate([
            'jadwalPilihan' => ['required', 'date', 'after:now'],
            'catatanSesi' => ['nullable', 'string', 'max:500'],
        ]);
        $this->langkahBayar = 2;
    }

    public function konfirmasiPembayaranQris()
    {
        $this->pesanSukses = null;
        $this->pesanError = null;
        $pesertaId = Auth::id();

        $rateKey = 'booking-vip:' . $pesertaId;
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $detik = RateLimiter::availableIn($rateKey);
            $this->pesanError = "Terlalu banyak percobaan pengiriman bukti pembayaran. Coba lagi dalam {$detik} detik.";
            return;
        }
        RateLimiter::hit($rateKey, 60);

        $this->validate([
            'jadwalPilihan' => ['required', 'date', 'after:now'],
            'catatanSesi' => ['nullable', 'string', 'max:500'],
            'buktiTransfer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $mentor = User::where('id', $this->mentorId)
            ->where('role', 'mentor')
            ->with('profilMentor')
            ->firstOrFail();

        if (! $mentor->profilMentor?->foto_qris || ! $mentor->profilMentor?->link_zoom_vip) {
            $this->pesanError = 'Layanan VIP untuk mentor ini belum aktif karena QRIS atau tautan ruang meeting belum dilengkapi mentor.';
            $this->bukaModalVip = false;
            $this->langkahBayar = 1;
            return;
        }

        $tarif = $mentor->profilMentor?->tarif_vip ?? 150000;
        $buktiPath = $this->buktiTransfer->store('bukti-bayar-vip', 'local');

        try {
            DB::transaction(function () use ($pesertaId, $mentor, $tarif, $buktiPath) {
                $sudahAda = SesiVip::where('peserta_id', $pesertaId)
                    ->where('mentor_id', $mentor->id)
                    ->whereIn('status', ['menunggu_konfirmasi', 'terkonfirmasi'])
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAda) {
                    throw new \DomainException('Anda masih memiliki pemesanan sesi VIP yang aktif atau sedang diverifikasi.');
                }

                SesiVip::create([
                    'peserta_id' => $pesertaId,
                    'mentor_id' => $mentor->id,
                    'tarif' => $tarif,
                    'jadwal_sesi' => $this->jadwalPilihan,
                    'status' => 'menunggu_konfirmasi',
                    'link_meeting' => null,
                    'catatan_peserta' => $this->catatanSesi,
                    'bukti_bayar' => $buktiPath,
                ]);
            });
        } catch (\DomainException $e) {
            Storage::disk('local')->delete($buktiPath);
            $this->pesanError = $e->getMessage();
            $this->bukaModalVip = false;
            $this->langkahBayar = 1;
            return;
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($buktiPath);
            throw $e;
        }

        $this->reset(['buktiTransfer', 'catatanSesi']);
        $this->bukaModalVip = false;
        $this->langkahBayar = 1;
        $this->pesanSukses = 'Bukti pembayaran QRIS berhasil dikirim! Mentor akan segera memverifikasi dan mengaktifkan tautan Zoom VIP Anda.';
    }

    public function batalkanSesiVip(int $sesiVipId): void
    {
        $this->pesanSukses = null;
        $this->pesanError = null;

        $sesi = SesiVip::where('id', $sesiVipId)
            ->where('peserta_id', Auth::id())
            ->where('mentor_id', $this->mentorId)
            ->where('status', 'menunggu_konfirmasi')
            ->first();

        if (! $sesi) {
            $this->pesanError = 'Pesanan VIP tidak dapat dibatalkan karena sudah diproses atau tidak ditemukan.';
            return;
        }

        $buktiPath = $sesi->bukti_bayar;
        $sesi->update(['status' => 'dibatalkan', 'bukti_bayar' => null]);

        if ($buktiPath) {
            Storage::disk('local')->delete($buktiPath);
        }

        $this->pesanSukses = 'Pesanan sesi VIP berhasil dibatalkan. Anda dapat menjadwalkan ulang kapan saja.';
    }

    public function render()
    {
        $mentor = User::where('id', $this->mentorId)
            ->where('role', 'mentor')
            ->with([
                'profilMentor',
                'materi' => fn ($q) => $q->latest()->take(10),
                'ulasanDiterima' => fn ($q) => $q->with('peserta:id,nama')->latest()->take(20),
            ])
            ->withAvg('ulasanDiterima', 'rating')
            ->withCount([
                'ulasanDiterima',
                'pengajuanMasuk as murid_aktif_count' => function ($q) {
                    $q->where('status', 'aktif');
                }
            ])
            ->firstOrFail();

        $pengajuan = PengajuanMentor::where('peserta_id', Auth::id())
            ->where('mentor_id', $this->mentorId)
            ->first();

        $sesiVipSaya = SesiVip::where('peserta_id', Auth::id())
            ->where('mentor_id', $this->mentorId)
            ->latest()
            ->first();

        $kuotaMaks = $mentor->profilMentor?->kuota_maks ?? 5;
        $sisaKuota = max(0, $kuotaMaks - $mentor->murid_aktif_count);

        return view('livewire.peserta.detail-mentor', [
            'mentor' => $mentor,
            'pengajuan' => $pengajuan,
            'sesiVipSaya' => $sesiVipSaya,
            'kuotaMaks' => $kuotaMaks,
            'sisaKuota' => $sisaKuota,
        ])->layout('layouts.app', ['title' => "Profil {$mentor->nama} - SpeakUp"]);
    }
}
