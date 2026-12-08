<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Murid Bimbingan Aktif</h1>
        <p class="text-sm text-slate-500">Pantau aktivitas latihan dan progres kemampuan public speaking setiap murid Anda.</p>
    </div>

    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <span>✓ {{ $pesanSukses }}</span>
            <button type="button" wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800 font-bold">&times;</button>
        </div>
    @endif

    @if($muridList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <div class="w-16 h-16 clay-icon clay-icon-blue mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Murid Aktif</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Peserta yang Anda terima pengajuannya akan muncul di sini.</p>
            <a href="{{ route('mentor.pengajuan-masuk') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-purple-600 text-white font-bold text-xs shadow hover:bg-purple-700">
                Lihat Pengajuan Masuk
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($muridList as $item)
                <div class="glass-card rounded-3xl p-6 border border-slate-100 flex flex-col justify-between hover:shadow-lg transition">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white font-black flex items-center justify-center text-xl shadow-md">
                                {{ substr($item['peserta']->nama, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">{{ $item['peserta']->nama }}</h3>
                                <p class="text-xs text-slate-400">{{ $item['peserta']->email }}</p>
                                <span class="inline-block mt-1 text-[10px] text-green-700 font-bold bg-green-50 px-2 py-0.5 rounded-md">
                                    Aktif sejak {{ $item['tanggal_aktif']->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Micro Stats -->
                        <div class="grid grid-cols-2 gap-3 p-3 rounded-2xl bg-slate-50 text-center">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Sesi Latihan</span>
                                <span class="text-base font-extrabold text-slate-900">{{ $item['total_sesi'] }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Rata-rata Skor AI</span>
                                <span class="text-base font-extrabold text-purple-700">
                                    {{ $item['rata_skor'] ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Latihan Terakhir -->
                        <div class="text-xs space-y-1 pt-1">
                            <span class="text-slate-400 block font-semibold text-[11px]">Latihan Terakhir:</span>
                            @if($item['latihan_terbaru'])
                                <div class="flex items-center justify-between p-2 rounded-xl bg-purple-50/50 border border-purple-100/50">
                                    <span class="font-medium text-slate-800 truncate mr-2">{{ $item['latihan_terbaru']->materi?->judul ?? 'Materi Dihapus' }}</span>
                                    <span class="text-purple-700 font-black whitespace-nowrap">{{ $item['latihan_terbaru']->skor ? $item['latihan_terbaru']->skor . ' pts' : '-' }}</span>
                                </div>
                            @else
                                <p class="text-slate-400 italic">Belum ada sesi latihan materi Anda.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                        @if($item['latihan_terbaru'])
                            <a wire:navigate href="{{ route('mentor.detail-latihan', $item['latihan_terbaru']->id) }}" class="flex-1 py-3 px-4 clay-btn clay-btn-primary text-xs flex items-center justify-center space-x-1.5">
                                <span>Lihat Latihan & Feedback &rarr;</span>
                            </a>
                        @endif
                        <button
                            type="button"
                            wire:click="selesaikanBimbingan({{ $item['pengajuan_id'] }})"
                            wire:confirm="Tandai bimbingan dengan {{ $item['peserta']->nama }} sebagai selesai? Slot kuota Anda akan terbuka kembali."
                            class="py-3 px-4 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 font-bold text-xs transition"
                        >
                            ✓ Tandai Selesai
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
