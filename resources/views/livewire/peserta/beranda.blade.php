<div class="space-y-8">
    <!-- Greeting Header (Terinspirasi langsung dari referensi "Good morning, Alex") -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-[#7B839E]">Selamat datang kembali,</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#2D3142] tracking-tight mt-0.5">{{ auth()->user()->nama }}</h1>
            <p class="text-xs sm:text-sm text-[#7B839E] mt-1">Latihan berikutnya sudah menunggumu hari ini.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('peserta.daftar-materi') }}" class="px-5 py-3 clay-btn clay-btn-primary text-xs sm:text-sm">
                + Mulai Latihan Baru
            </a>
            <a href="{{ route('peserta.daftar-mentor') }}" class="px-5 py-3 clay-btn clay-btn-secondary text-xs sm:text-sm">
                Cari Mentor Ahli
            </a>
        </div>
    </div>

    <!-- Highlight Lavender Clay Banner (seperti kartu "Today - 3 tasks" di referensi) -->
    @php
        $persentase = min(100, round(($latihanMingguIni / max(1, $target->jumlah_sesi)) * 100));
    @endphp
    <div class="clay-lavender p-6 sm:p-7 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center space-x-5">
            <div class="w-16 h-16 clay-icon clay-icon-lavender shrink-0">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#6D62E8]">Target Minggu Ini</span>
                    <button type="button" wire:click="$toggle('editTarget')" class="text-[11px] font-bold text-[#5E52E5] underline hover:text-[#3D33B8]">
                        {{ $editTarget ? 'Batal' : 'Ubah Target' }}
                    </button>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#2D3142] mt-0.5">
                    {{ $latihanMingguIni }} dari {{ $target->jumlah_sesi }} Sesi Latihan
                </h2>
                <p class="text-xs text-[#5E6680] mt-1">
                    {{ $persentase >= 100 ? 'Luar biasa! Target minggu ini sudah tercapai.' : 'Tersisa ' . max(0, $target->jumlah_sesi - $latihanMingguIni) . ' sesi lagi untuk mencapai target mingguan.' }}
                </p>

                @if($editTarget)
                    <form wire:submit="simpanTargetMingguan" class="mt-3 flex flex-wrap items-center gap-2">
                        <label for="targetSesiInput" class="text-xs font-bold text-[#2D3142]">Target sesi (1–14):</label>
                        <input
                            id="targetSesiInput"
                            type="number"
                            min="1"
                            max="14"
                            wire:model="targetSesiInput"
                            class="w-20 px-3 py-1.5 text-xs font-bold text-center rounded-xl border border-purple-200 bg-white"
                        >
                        <button type="submit" class="px-3.5 py-1.5 clay-btn clay-btn-primary text-xs">
                            Simpan
                        </button>
                        @error('targetSesiInput')
                            <span class="w-full text-[11px] text-red-600 font-semibold">{{ $message }}</span>
                        @enderror
                    </form>
                @elseif($pesanTarget)
                    <p class="text-[11px] font-bold text-emerald-700 mt-1.5">✓ {{ $pesanTarget }}</p>
                @endif
            </div>
        </div>

        <div class="w-full md:w-64 space-y-2">
            <div class="flex justify-between text-xs font-bold text-[#5E52E5]">
                <span>Progres Mingguan</span>
                <span>{{ $persentase }}%</span>
            </div>
            <div class="w-full h-3.5 clay-progress-track overflow-hidden">
                <div class="clay-progress-fill h-full transition-all duration-500" style="width: {{ $persentase }}%"></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Clay Tiles (Crisp Vector Icons seperti referensi Claymorphism) -->
    <div class="space-y-3">
        <h2 class="text-sm font-bold text-[#2D3142]">Aksi Cepat</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('peserta.daftar-materi') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#7E74F1] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Latihan Baru</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">Rekam & Timer</span>
            </a>

            <a href="{{ route('peserta.daftar-mentor') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#5B9BF3] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Cari Mentor</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">{{ $mentorAktif->count() }} mentor aktif</span>
            </a>

            <a href="{{ route('peserta.riwayat') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#E58377] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Riwayat</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">Skor & Feedback</span>
            </a>

            <a href="{{ route('peserta.progres') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#3DB882] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Progres AI</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">Rata-rata: {{ $rataRataSkor ?? '-' }}</span>
            </a>
        </div>
    </div>

    <!-- Active Mentors & Recent Practices -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Mentor Aktif List -->
        <div class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#2D3142]">Mentor Anda</h2>
                <a href="{{ route('peserta.mentor-saya') }}" class="text-xs font-bold text-[#7E74F1] hover:underline">Lihat Semua</a>
            </div>

            @if($mentorAktif->isEmpty())
                <div class="clay-card p-8 text-center">
                    <div class="w-14 h-14 clay-icon clay-icon-lavender mx-auto mb-3">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-[#2D3142] text-sm">Belum Ada Mentor Aktif</h3>
                    <p class="text-xs text-[#7B839E] mt-1 mb-5">Ajukan diri ke mentor pilihan untuk mendapatkan bimbingan dan materi khusus.</p>
                    <a href="{{ route('peserta.daftar-mentor') }}" class="inline-flex px-5 py-2.5 clay-btn clay-btn-primary text-xs">
                        Cari Mentor Sekarang
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($mentorAktif as $index => $pengajuan)
                        @php
                            $iconColors = ['clay-icon-lavender', 'clay-icon-blue', 'clay-icon-peach', 'clay-icon-mint'];
                            $iconClass = $iconColors[$index % count($iconColors)];
                        @endphp
                        <a href="{{ route('peserta.detail-mentor', $pengajuan->mentor_id) }}" class="clay-card-sm p-4 flex items-center justify-between group">
                            <div class="flex items-center space-x-3.5">
                                @if($pengajuan->mentor->profilMentor?->foto)
                                    <img src="{{ asset('storage/' . $pengajuan->mentor->profilMentor->foto) }}" alt="{{ $pengajuan->mentor->nama }}" class="w-12 h-12 rounded-2xl object-cover shadow-md border-2 border-white">
                                @else
                                    <div class="w-12 h-12 clay-icon {{ $iconClass }} font-extrabold text-base">
                                        {{ strtoupper(substr($pengajuan->mentor->nama, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-sm font-bold text-[#2D3142] group-hover:text-[#7E74F1] transition">{{ $pengajuan->mentor->nama }}</h4>
                                    <p class="text-xs text-[#7B839E]">{{ $pengajuan->mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }}</p>
                                </div>
                            </div>
                            <span class="text-[#7B839E] group-hover:text-[#7E74F1] font-bold text-lg">&rsaquo;</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Practice History -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#2D3142]">Latihan Terbaru</h2>
                <a href="{{ route('peserta.riwayat') }}" class="text-xs font-bold text-[#7E74F1] hover:underline">Lihat Semua</a>
            </div>

            @if($latihanTerakhir->isEmpty())
                <div class="clay-card p-8 text-center">
                    <div class="w-14 h-14 clay-icon clay-icon-peach mx-auto mb-3">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                    </div>
                    <h3 class="font-bold text-[#2D3142] text-sm">Belum Ada Sesi Latihan</h3>
                    <p class="text-xs text-[#7B839E] mt-1 mb-5">Pilih materi dan mulailah latihan public speaking pertamamu!</p>
                    <a href="{{ route('peserta.daftar-materi') }}" class="inline-flex px-5 py-2.5 clay-btn clay-btn-primary text-xs">
                        Pilih Materi Latihan
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($latihanTerakhir as $index => $lat)
                        @php
                            $iconColors = ['clay-icon-lavender', 'clay-icon-blue', 'clay-icon-peach', 'clay-icon-mint'];
                            $iconClass = $iconColors[$index % count($iconColors)];
                        @endphp
                        <a href="{{ route('peserta.hasil-latihan', $lat->id) }}" class="clay-card-sm p-4 flex items-center justify-between group">
                            <div class="flex items-center space-x-4 min-w-0">
                                <div class="w-12 h-12 clay-icon {{ $iconClass }} shrink-0">
                                    @if($lat->sumber === 'suara')
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                                    @else
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-[#2D3142] truncate group-hover:text-[#7E74F1] transition">{{ $lat->materi?->judul ?? 'Materi Dihapus' }}</h4>
                                    <p class="text-xs text-[#7B839E] mt-0.5">
                                        {{ $lat->durasi_detik }}d &bull; {{ $lat->materi?->topik ?? 'Umum' }} &bull; {{ $lat->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 shrink-0 ml-3">
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $lat->skor ? 'bg-[#ECE8FF] text-[#6458E6]' : 'bg-[#EEF1F9] text-[#7B839E]' }}">
                                    {{ $lat->skor ? $lat->skor . ' pts' : 'Tanpa Skor' }}
                                </span>
                                <span class="text-[#7B839E] group-hover:text-[#7E74F1] font-bold text-lg">&rsaquo;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
