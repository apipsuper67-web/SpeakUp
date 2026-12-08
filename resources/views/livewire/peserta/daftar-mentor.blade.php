<div class="space-y-6">
    <!-- Header & Filter Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Mentor Public Speaking</h1>
            <p class="text-sm text-slate-500">Temukan mentor ahli untuk membimbing teknik vokal, gestur, dan penyusunan materi Anda.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Filter Bidang Keahlian -->
            <select wire:model.live="filterBidang" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">Semua Bidang Keahlian</option>
                @foreach($bidangKeahlianList as $bidang)
                    <option value="{{ $bidang }}">{{ $bidang }}</option>
                @endforeach
            </select>

            <!-- Urutan -->
            <select wire:model.live="urutan" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="rating_tertinggi">Rating Tertinggi</option>
                <option value="terbanyak_dipilih">Terbanyak Dipilih</option>
                <option value="kuota_tersedia">Kuota Tersedia Terbanyak</option>
            </select>
        </div>
    </div>

    <!-- Mentors Grid -->
    @if($mentors->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <span class="text-4xl">🔍</span>
            <h3 class="text-base font-bold text-slate-800 mt-3">Tidak Ada Mentor Ditemukan</h3>
            <p class="text-xs text-slate-500 mt-1">Coba ubah filter bidang keahlian Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($mentors as $mentor)
                @php
                    $profil = $mentor->profilMentor;
                    $kuotaMaks = $profil?->kuota_maks ?? 5;
                    $muridAktif = $mentor->murid_aktif_count ?? 0;
                    $sisaKuota = max(0, $kuotaMaks - $muridAktif);
                    $ratingAvg = $mentor->ulasan_diterima_avg_rating ? number_format($mentor->ulasan_diterima_avg_rating, 1) : null;
                    $statusPengajuan = $pengajuanSaya[$mentor->id] ?? null;
                @endphp

                <div class="glass-card rounded-3xl p-6 flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition duration-300 border border-slate-100">
                    <div>
                        <!-- Header Card: Photo & Basic Info -->
                        <div class="flex items-start space-x-4">
                            @if($profil?->foto)
                                <img src="{{ asset('storage/' . $profil->foto) }}" alt="{{ $mentor->nama }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-md">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xl shadow-md">
                                    {{ substr($mentor->nama, 0, 1) }}
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-purple-50 text-purple-700">
                                    {{ $profil?->bidang_keahlian ?? 'Public Speaking' }}
                                </span>
                                <h3 class="text-base font-extrabold text-slate-900 truncate mt-1">{{ $mentor->nama }}</h3>
                                <p class="text-xs text-slate-500 truncate">{{ $profil?->pendidikan ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Bio Snippet -->
                        <p class="text-xs text-slate-600 mt-4 line-clamp-2 leading-relaxed">
                            {{ $profil?->bio ?: 'Mentor berpengalaman siap membimbing Anda tampil lebih percaya diri.' }}
                        </p>

                        <!-- Stats Row -->
                        <div class="grid grid-cols-2 gap-2 mt-5 p-3 rounded-2xl bg-slate-50/80 border border-slate-100/80 text-center">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Rating Rata-rata</span>
                                <div class="flex items-center justify-center space-x-1 mt-0.5">
                                    <span class="text-amber-500 text-sm">★</span>
                                    <span class="text-xs font-black text-slate-800">
                                        {{ $ratingAvg ? $ratingAvg : 'Belum ada' }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Sisa Kuota</span>
                                <span class="text-xs font-black {{ $sisaKuota > 0 ? 'text-green-600' : 'text-red-500' }} mt-0.5 block">
                                    {{ $sisaKuota }} / {{ $kuotaMaks }} Kursi
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Button & Status -->
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        @if($statusPengajuan === 'aktif')
                            <span class="text-xs font-bold text-green-700 bg-green-50 px-3 py-1.5 rounded-xl border border-green-200">
                                ✓ Mentor Aktif
                            </span>
                        @elseif($statusPengajuan === 'pending')
                            <span class="text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200">
                                ⏳ Menunggu Persetujuan
                            </span>
                        @elseif($statusPengajuan === 'ditolak')
                            <span class="text-xs font-bold text-red-700 bg-red-50 px-3 py-1.5 rounded-xl border border-red-200">
                                ✕ Pengajuan Ditolak
                            </span>
                        @else
                            <span class="text-xs text-slate-400">
                                {{ $sisaKuota > 0 ? 'Tersedia' : 'Penuh' }}
                            </span>
                        @endif

                        <a href="{{ route('peserta.detail-mentor', $mentor->id) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-md shadow-purple-500/20 transition">
                            Lihat Profil &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $mentors->links() }}
        </div>
    @endif
</div>
