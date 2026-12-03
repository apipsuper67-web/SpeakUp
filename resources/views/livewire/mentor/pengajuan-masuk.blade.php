<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengajuan Masuk dari Peserta</h1>
            <p class="text-sm text-slate-500">Tinjau dan terima peserta untuk bimbingan public speaking intensif.</p>
        </div>

        <div class="glass-card px-4 py-2.5 rounded-2xl flex items-center space-x-3 text-xs">
            <span class="text-slate-400 font-medium">Kapasitas Kursi:</span>
            <span class="font-bold {{ $sisaKuota > 0 ? 'text-green-600' : 'text-red-500' }}">
                {{ $jumlahAktif }} Aktif / {{ $kuotaMaks }} Kuota (Sisa: {{ $sisaKuota }})
            </span>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ $pesanSukses }}</span>
            </div>
            <button wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800">&times;</button>
        </div>
    @endif

    @if($pesanError)
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>⚠️</span>
                <span>{{ $pesanError }}</span>
            </div>
            <button wire:click="$set('pesanError', null)" class="text-red-600 hover:text-red-800">&times;</button>
        </div>
    @endif

    @if($pengajuanList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <div class="w-16 h-16 clay-icon clay-icon-lavender mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Tidak Ada Pengajuan Pending</h3>
            <p class="text-xs text-slate-500 mt-1">Saat ini semua pengajuan bimbingan telah diproses atau belum ada peserta baru.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($pengajuanList as $pengajuan)
                <div class="glass-card rounded-3xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-slate-100">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-700 font-black flex items-center justify-center text-xl">
                            {{ substr($pengajuan->peserta->nama, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">{{ $pengajuan->peserta->nama }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $pengajuan->peserta->email }} &bull; Mengajukan pada {{ $pengajuan->tanggal_pengajuan->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi Terima & Tolak -->
                    <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
                        <button 
                            wire:click="tolakPengajuan({{ $pengajuan->id }})" 
                            wire:confirm="Yakin ingin menolak pengajuan dari peserta ini?"
                            class="px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition"
                        >
                            Tolak
                        </button>
                        
                        <button 
                            wire:click="terimaPengajuan({{ $pengajuan->id }})" 
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-purple-500/20 transition flex items-center space-x-1.5"
                        >
                            <span>✓ Terima Peserta</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
