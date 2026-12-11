<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Mentor & Status Pengajuan Saya</h1>
            <p class="text-sm text-slate-500">Kelola bimbingan dengan mentor yang sudah Anda ajukan.</p>
        </div>
        <a href="{{ route('peserta.daftar-mentor') }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow transition">
            + Cari Mentor Baru
        </a>
    </div>

    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <span>✓ {{ $pesanSukses }}</span>
            <button type="button" wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800 font-bold">&times;</button>
        </div>
    @endif

    @if($pengajuanList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <span class="text-4xl">📋</span>
            <h3 class="text-base font-bold text-slate-800 mt-3">Belum Ada Pengajuan Bimbingan</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Pilih mentor yang sesuai dengan minat topik Anda dan ajukan bimbingan.</p>
            <a href="{{ route('peserta.daftar-mentor') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-purple-600 text-white font-bold text-xs shadow hover:bg-purple-700">
                Jelajahi Mentor
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($pengajuanList as $pengajuan)
                <div class="glass-card p-6 rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-slate-100">
                    <div class="flex items-center space-x-4">
                        @if($pengajuan->mentor->profilMentor?->foto)
                            <img src="{{ asset('storage/' . $pengajuan->mentor->profilMentor->foto) }}" alt="{{ $pengajuan->mentor->nama }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white font-black flex items-center justify-center text-xl">
                                {{ substr($pengajuan->mentor->nama, 0, 1) }}
                            </div>
                        @endif

                        <div>
                            <div class="flex items-center space-x-2">
                                <h3 class="text-base font-extrabold text-slate-900">{{ $pengajuan->mentor->nama }}</h3>
                                <!-- Status Badge -->
                                @if($pengajuan->status === 'aktif')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Aktif</span>
                                @elseif($pengajuan->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Menunggu Persetujuan</span>
                                @elseif($pengajuan->status === 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700">Ditolak</span>
                                @elseif($pengajuan->status === 'selesai')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">Selesai</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Bidang: {{ $pengajuan->mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }} &bull; Diajukan pada {{ $pengajuan->tanggal_pengajuan->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 w-full sm:w-auto justify-end">
                        @if($pengajuan->status === 'selesai')
                            <a wire:navigate href="{{ route('peserta.sertifikat', $pengajuan->id) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow transition">
                                Lihat Sertifikat
                            </a>
                        @endif
                        @if(in_array($pengajuan->status, ['aktif', 'selesai']))
                            <a href="{{ route('peserta.beri-ulasan', $pengajuan->mentor_id) }}" class="px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-xs border border-amber-200 transition">
                                ★ Beri Ulasan
                            </a>
                            <a href="{{ route('peserta.daftar-materi') }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow transition">
                                Lihat Materi &rarr;
                            </a>
                        @elseif($pengajuan->status === 'pending')
                            <button
                                type="button"
                                wire:click="batalkanPengajuan({{ $pengajuan->id }})"
                                wire:confirm="Batalkan pengajuan bimbingan ke mentor {{ $pengajuan->mentor->nama }}?"
                                class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition"
                            >
                                Batalkan Pengajuan
                            </button>
                            <a href="{{ route('peserta.detail-mentor', $pengajuan->mentor_id) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                                Detail Mentor
                            </a>
                        @else
                            <a href="{{ route('peserta.detail-mentor', $pengajuan->mentor_id) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                                {{ $pengajuan->status === 'ditolak' ? 'Ajukan Ulang' : 'Detail Mentor' }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $pengajuanList->links() }}
        </div>
    @endif
</div>
