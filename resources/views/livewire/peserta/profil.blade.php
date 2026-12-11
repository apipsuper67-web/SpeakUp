<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header Profil -->
    <div class="clay-lavender p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center gap-5">
        <div class="w-20 h-20 clay-avatar flex items-center justify-center text-3xl font-extrabold shrink-0 select-none">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
        </div>
        <div class="min-w-0">
            <span class="inline-block px-3 py-0.5 rounded-full bg-white/70 text-[#493DC4] text-[11px] font-extrabold uppercase tracking-wider">Peserta SpeakUp</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#2D3142] mt-1 truncate">{{ $user->nama }}</h1>
            <p class="text-sm text-[#4B5268] truncate">{{ $user->email }}</p>
            <p class="text-xs text-[#4B5268] mt-1">Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}</p>
        </div>
    </div>

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="clay-card-sm p-4 text-center">
            <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Total Latihan</span>
            <span class="text-xl font-extrabold text-[#5346D9]">{{ $totalLatihan }}</span>
        </div>
        <div class="clay-card-sm p-4 text-center">
            <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Rata-rata Skor AI</span>
            <span class="text-xl font-extrabold text-[#187A4F]">{{ $rataSkor ?? '-' }}</span>
        </div>
        <div class="clay-card-sm p-4 text-center">
            <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Total Waktu Bicara</span>
            <span class="text-xl font-extrabold text-[#2563C9]">{{ $totalMenit }} mnt</span>
        </div>
        <div class="clay-card-sm p-4 text-center">
            <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Mentor Aktif</span>
            <span class="text-xl font-extrabold text-[#C24135]">{{ $jumlahMentorAktif }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Form Edit Profil -->
        <div class="clay-card p-6 sm:p-7 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#2D3142]">Informasi Akun</h2>
                <p class="text-xs text-[#4B5268]">Nama ini akan tercetak di sertifikat kelulusan Anda.</p>
            </div>

            @if($pesanProfil)
                <div class="p-3 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs font-semibold flex items-center justify-between">
                    <span>✓ {{ $pesanProfil }}</span>
                    <button type="button" wire:click="$set('pesanProfil', null)" aria-label="Tutup pesan" class="text-green-700 hover:text-green-900 font-bold text-sm leading-none ml-2">&times;</button>
                </div>
            @endif

            <form wire:submit="simpanProfil" class="space-y-4">
                <div>
                    <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-[#4B5268] mb-1.5">Nama Lengkap</label>
                    <input type="text" id="nama" wire:model="nama" autocomplete="name" class="w-full px-4 py-3 text-sm">
                    @error('nama') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#4B5268] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" wire:model="email" autocomplete="email" class="w-full px-4 py-3 text-sm">
                    @error('email') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="simpanProfil" class="w-full py-3 clay-btn clay-btn-primary text-sm">
                    <span wire:loading.remove wire:target="simpanProfil">Simpan Perubahan</span>
                    <span wire:loading wire:target="simpanProfil">Menyimpan...</span>
                </button>
            </form>
        </div>

        <!-- Form Ganti Password -->
        <div class="clay-card p-6 sm:p-7 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#2D3142]">Ganti Kata Sandi</h2>
                <p class="text-xs text-[#4B5268]">Gunakan minimal 8 karakter agar akun Anda tetap aman.</p>
            </div>

            @if($pesanPassword)
                <div class="p-3 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs font-semibold flex items-center justify-between">
                    <span>✓ {{ $pesanPassword }}</span>
                    <button type="button" wire:click="$set('pesanPassword', null)" aria-label="Tutup pesan" class="text-green-700 hover:text-green-900 font-bold text-sm leading-none ml-2">&times;</button>
                </div>
            @endif

            <form wire:submit="gantiPassword" class="space-y-4">
                <div>
                    <label for="passwordLama" class="block text-xs font-bold uppercase tracking-wider text-[#4B5268] mb-1.5">Kata Sandi Lama</label>
                    <input type="password" id="passwordLama" wire:model="passwordLama" autocomplete="current-password" class="w-full px-4 py-3 text-sm">
                    @error('passwordLama') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="passwordBaru" class="block text-xs font-bold uppercase tracking-wider text-[#4B5268] mb-1.5">Kata Sandi Baru</label>
                    <input type="password" id="passwordBaru" wire:model="passwordBaru" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full px-4 py-3 text-sm">
                    @error('passwordBaru') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="passwordBaru_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#4B5268] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="passwordBaru_confirmation" wire:model="passwordBaru_confirmation" autocomplete="new-password" class="w-full px-4 py-3 text-sm">
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="gantiPassword" class="w-full py-3 clay-btn clay-btn-secondary text-sm">
                    <span wire:loading.remove wire:target="gantiPassword">Ganti Kata Sandi</span>
                    <span wire:loading wire:target="gantiPassword">Memproses...</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Sertifikat Saya -->
    <div class="clay-card p-6 sm:p-7 space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-[#2D3142]">Sertifikat Saya</h2>
            <p class="text-xs text-[#4B5268]">Sertifikat terbit otomatis saat mentor menandai bimbingan Anda selesai.</p>
        </div>

        @if($sertifikatList->isEmpty())
            <div class="p-6 rounded-2xl bg-[#F6F8FE] border border-[#E6EAF5] text-center">
                <p class="text-sm font-bold text-[#2D3142]">Belum ada sertifikat</p>
                <p class="text-xs text-[#4B5268] mt-1">Selesaikan program bimbingan bersama mentor untuk mendapatkan sertifikat kelulusan.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($sertifikatList as $item)
                    <div class="clay-card-sm p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#2D3142] truncate">Program Mentoring bersama {{ $item->mentor?->nama ?? 'Mentor' }}</p>
                            <p class="text-xs text-[#4B5268]">
                                No. SPK-{{ $item->updated_at?->format('Y') ?? now()->format('Y') }}-{{ str_pad((string) $item->id, 5, '0', STR_PAD_LEFT) }}
                                &bull; Lulus {{ $item->updated_at?->translatedFormat('d F Y') ?? '-' }}
                            </p>
                        </div>
                        <a wire:navigate href="{{ route('peserta.sertifikat', $item->id) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow text-center shrink-0">
                            Lihat Sertifikat
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
