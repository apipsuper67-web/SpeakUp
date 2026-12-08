<div class="space-y-8">
    <!-- Greeting Header Mentor (Claymorphism style) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-[#7B839E]">Portal Pembimbing SpeakUp,</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#2D3142] tracking-tight mt-0.5">{{ auth()->user()->nama }}</h1>
            <p class="text-xs sm:text-sm text-[#7B839E] mt-1">Bantu murid meningkatkan kepercayaan diri lewat feedback terbaik Anda.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('mentor.pengajuan-masuk') }}" class="px-5 py-3 clay-btn clay-btn-primary text-xs sm:text-sm">
                Pengajuan Masuk ({{ $jumlahPengajuanPending }})
            </a>
            <a href="{{ route('mentor.kelola-materi') }}" class="px-5 py-3 clay-btn clay-btn-secondary text-xs sm:text-sm">
                + Buat Materi Baru
            </a>
        </div>
    </div>

    <!-- Highlight Lavender Clay Summary Banner -->
    <div class="clay-lavender p-6 sm:p-7 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center space-x-5">
            <div class="w-16 h-16 clay-icon clay-icon-lavender shrink-0">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#6D62E8]">Kapasitas Bimbingan Aktif</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#2D3142] mt-0.5">
                    {{ $jumlahMuridAktif }} dari {{ $kuotaMaks }} Murid Aktif
                </h2>
                <p class="text-xs text-[#5E6680] mt-1">
                    Sisa kursi tersedia: <strong>{{ max(0, $kuotaMaks - $jumlahMuridAktif) }}</strong> &bull; Menunggu persetujuan: <strong>{{ $jumlahPengajuanPending }}</strong>
                </p>
            </div>
        </div>
        <a href="{{ route('mentor.profil') }}" class="px-5 py-2.5 clay-btn clay-btn-secondary text-xs self-start md:self-center">
            Atur Kuota & QRIS VIP &rarr;
        </a>
    </div>

    <!-- Quick Actions Clay Tiles (Crisp Vector Icons) -->
    <div class="space-y-3">
        <h2 class="text-sm font-bold text-[#2D3142]">Aksi Cepat Mentor</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('mentor.pengajuan-masuk') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#7E74F1] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Pengajuan</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">{{ $jumlahPengajuanPending }} pending</span>
            </a>

            <a href="{{ route('mentor.murid-aktif') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#5B9BF3] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Murid Aktif</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">{{ $jumlahMuridAktif }} murid</span>
            </a>

            <a href="{{ route('mentor.kelola-materi') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#E58377] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Kelola Materi</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">Buat & edit modul</span>
            </a>

            <a href="{{ route('mentor.kelola-vip') }}" class="clay-card-sm p-5 flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 clay-icon clay-icon-white text-[#F2992E] mb-3 group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                <span class="text-xs font-bold text-[#2D3142]">Sesi VIP Zoom</span>
                <span class="text-[10px] text-[#7B839E] mt-0.5">Jadwal & bukti bayar</span>
            </a>
        </div>
    </div>

    <!-- Latihan Terbaru Dari Murid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#2D3142]">Latihan Terbaru dari Murid</h2>
                <p class="text-xs text-[#7B839E]">Dengarkan rekaman suara, baca transkrip, dan berikan catatan bimbingan Anda.</p>
            </div>
            <a href="{{ route('mentor.murid-aktif') }}" class="text-xs font-bold text-[#7E74F1] hover:underline">
                Lihat Murid Aktif
            </a>
        </div>

        @if($latihanTerbaru->isEmpty())
            <div class="clay-card p-12 text-center">
                <div class="w-14 h-14 clay-icon clay-icon-blue mx-auto mb-3">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                </div>
                <p class="text-xs text-[#7B839E]">Belum ada murid yang melakukan latihan pada materi Anda.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($latihanTerbaru as $index => $lat)
                    @php
                        $iconColors = ['clay-icon-lavender', 'clay-icon-blue', 'clay-icon-peach', 'clay-icon-mint'];
                        $iconClass = $iconColors[$index % count($iconColors)];
                    @endphp
                    <div class="clay-card-sm p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4 min-w-0">
                            <div class="w-12 h-12 clay-icon {{ $iconClass }} font-extrabold text-base shrink-0">
                                {{ strtoupper(substr($lat->peserta->nama, 0, 1)) }}
                            </div>
                            <div class="min-w-0 space-y-0.5">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-[#2D3142] text-sm">{{ $lat->peserta?->nama ?? '-' }}</span>
                                    <span class="text-xs text-[#7B839E]">&bull; {{ $lat->created_at->diffForHumans() }}</span>
                                </div>
                                <h4 class="text-xs font-bold text-[#6D62E8] truncate">{{ $lat->materi?->judul ?? 'Materi Dihapus' }}</h4>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#7B839E]">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#7E74F1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $lat->durasi_detik }}d
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        @if($lat->sumber === 'suara')
                                            <svg class="w-3.5 h-3.5 text-[#5B9BF3]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                                            Suara
                                        @else
                                            <svg class="w-3.5 h-3.5 text-[#E58377]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                            Teks
                                        @endif
                                    </span>
                                    <span>Skor AI: <strong class="text-[#2D3142]">{{ $lat->skor ? $lat->skor : '-' }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3 w-full sm:w-auto justify-between sm:justify-end">
                            @if($lat->feedback->isNotEmpty())
                                <span class="text-[11px] font-bold text-[#2F9E68] bg-[#DCF7EA] px-3 py-1.5 rounded-full">
                                    ✓ Sudah Ditanggapi
                                </span>
                            @else
                                <span class="text-[11px] font-bold text-[#C97A16] bg-[#FFF0D1] px-3 py-1.5 rounded-full">
                                    Perlu Tanggapan
                                </span>
                            @endif

                            <a href="{{ route('mentor.detail-latihan', $lat->id) }}" class="px-4 py-2.5 clay-btn clay-btn-primary text-xs">
                                Beri Feedback &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
