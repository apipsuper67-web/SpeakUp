<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Materi Latihan Public Speaking</h1>
            <p class="text-sm text-slate-500">Materi eksklusif yang dirancang oleh mentor aktif Anda.</p>
        </div>

        @if($hasActiveMentor)
            <div class="flex flex-wrap items-center gap-3">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="cari" 
                    placeholder="Cari judul materi..." 
                    class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                >

                <select wire:model.live="filterTopik" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Semua Topik</option>
                    @foreach($topikList as $tp)
                        <option value="{{ $tp }}">{{ $tp }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>

    @if(! $hasActiveMentor)
        <div class="glass-card p-12 rounded-3xl text-center max-w-xl mx-auto space-y-3">
            <span class="text-4xl">🔒</span>
            <h3 class="text-lg font-bold text-slate-800">Materi Belum Tersedia</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Anda hanya dapat melihat dan memakai materi dari mentor yang status bimbingannya sudah <strong>aktif</strong>.
            </p>
            <div class="pt-2">
                <a href="{{ route('peserta.daftar-mentor') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow">
                    Ajukan Bimbingan ke Mentor &rarr;
                </a>
            </div>
        </div>
    @elseif($materiList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <span class="text-4xl">📚</span>
            <h3 class="text-base font-bold text-slate-800 mt-2">Belum Ada Materi Ditemukan</h3>
            <p class="text-xs text-slate-500 mt-1">Mentor Anda belum menambahkan materi latihan atau kata kunci tidak sesuai.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($materiList as $materi)
                <div class="glass-card rounded-3xl p-6 flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition duration-300 border border-slate-100">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-700">
                                {{ $materi->topik }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500">
                                <svg class="w-3.5 h-3.5 text-[#7E74F1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ floor($materi->target_durasi_detik / 60) }}m {{ $materi->target_durasi_detik % 60 }}s
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 line-clamp-2">{{ $materi->judul }}</h3>
                        
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $materi->isi }}
                        </p>

                        <!-- Mentor Info -->
                        <div class="pt-3 border-t border-slate-100 flex items-center space-x-2.5">
                            @if($materi->mentor->profilMentor?->foto)
                                <img src="{{ asset('storage/' . $materi->mentor->profilMentor->foto) }}" alt="{{ $materi->mentor->nama }}" class="w-7 h-7 rounded-lg object-cover">
                            @else
                                <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                    {{ substr($materi->mentor->nama, 0, 1) }}
                                </div>
                            @endif
                            <span class="text-xs font-medium text-slate-600 truncate">{{ $materi->mentor->nama }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <a href="{{ route('peserta.latihan', $materi->id) }}" class="w-full py-2.5 px-4 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-md shadow-purple-500/20 transition flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                            <span>Mulai Sesi Latihan</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $materiList->links() }}
        </div>
    @endif
</div>
