<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Latihan Public Speaking</h1>
            <p class="text-sm text-slate-500">Semua rekaman sesi latihan mandiri dan evaluasi Anda.</p>
        </div>

        <!-- Filter Tanggal -->
        <div class="flex flex-wrap items-center gap-2">
            <input 
                type="date" 
                wire:model.live="filterTanggalMulai" 
                class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
            <span class="text-xs text-slate-400">s/d</span>
            <input 
                type="date" 
                wire:model.live="filterTanggalSelesai" 
                class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
            @if($filterTanggalMulai || $filterTanggalSelesai)
                <button wire:click="resetFilter" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                    Reset
                </button>
            @endif
        </div>
    </div>

    @if($riwayatLatihan->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <div class="w-14 h-14 clay-icon clay-icon-lavender mx-auto mb-3">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800 mt-2">Tidak Ada Riwayat Latihan</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Mulai latihan pertamamu sekarang untuk melihat rekaman analisis di sini.</p>
            <a href="{{ route('peserta.daftar-materi') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-purple-600 text-white font-bold text-xs shadow hover:bg-purple-700">
                Mulai Latihan
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($riwayatLatihan as $latihan)
                <div class="glass-card rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:shadow-md transition border border-slate-100">
                    <div class="space-y-1.5 flex-1 min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-purple-50 text-purple-700">
                                {{ $latihan->materi?->topik ?? 'Umum' }}
                            </span>
                            <span class="text-xs text-slate-400">&bull; {{ $latihan->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 truncate">{{ $latihan->materi?->judul ?? 'Materi Dihapus' }}</h3>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#7E74F1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $latihan->durasi_detik }} detik
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                @if($latihan->sumber === 'suara')
                                    <svg class="w-3.5 h-3.5 text-[#5B9BF3]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                                    Suara
                                @else
                                    <svg class="w-3.5 h-3.5 text-[#E58377]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    Teks
                                @endif
                            </span>
                            <span>Mentor: {{ $latihan->materi?->mentor?->nama ?? '-' }}</span>
                            @if($latihan->feedback->isNotEmpty())
                                <span class="text-green-600 font-semibold">✓ Feedback siap</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 w-full sm:w-auto justify-between sm:justify-end">
                        <div class="text-right">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Skor AI</span>
                            <span class="text-base font-black {{ $latihan->skor ? 'text-purple-700' : 'text-slate-400' }}">
                                {{ $latihan->skor ? $latihan->skor . ' / 100' : 'Belum dinilai' }}
                            </span>
                        </div>

                        <a wire:navigate href="{{ route('peserta.hasil-latihan', $latihan->id) }}" class="px-4 py-2.5 clay-btn clay-btn-primary text-xs">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $riwayatLatihan->links() }}
        </div>
    @endif
</div>
