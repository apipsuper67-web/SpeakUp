<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Sesi VIP Tatap Muka (Zoom)</h1>
            <p class="text-sm text-slate-500">Pemesanan bimbingan intensif 1-on-1 dengan penghasilan tambahan untuk Anda.</p>
        </div>

        <div class="glass-card px-5 py-3 rounded-2xl flex items-center space-x-3 bg-gradient-to-r from-purple-50 to-amber-50 border border-amber-200">
            <div class="w-10 h-10 clay-icon clay-icon-lavender shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Estimasi Pendapatan VIP</span>
                <span class="text-lg font-black text-amber-700">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ $pesanSukses }}</span>
            </div>
            <button type="button" wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800">&times;</button>
        </div>
    @endif

    @if($pesanError)
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>⚠️</span>
                <span>{{ $pesanError }}</span>
            </div>
            <button type="button" wire:click="$set('pesanError', null)" class="text-red-600 hover:text-red-800">&times;</button>
        </div>
    @endif

    @if($sesiList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <div class="w-16 h-16 clay-icon clay-icon-lavender mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Pemesanan Sesi VIP</h3>
            <p class="text-xs text-slate-500 mt-1">Peserta yang ingin bimbingan langsung via Zoom akan muncul di sini.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($sesiList as $item)
                <div class="glass-card rounded-3xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border border-slate-100">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <h3 class="text-base font-extrabold text-slate-900">{{ $item->peserta->nama }}</h3>
                            @if($item->status === 'terkonfirmasi')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Terkonfirmasi</span>
                            @elseif($item->status === 'menunggu_konfirmasi')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Menunggu Konfirmasi</span>
                            @elseif($item->status === 'selesai')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Selesai</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-600">Dibatalkan</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">
                            Jadwal: <strong>{{ $item->jadwal_sesi->format('d M Y, H:i') }} WIB</strong> &bull; Tarif: <strong>Rp {{ number_format($item->tarif, 0, ',', '.') }}</strong>
                        </p>
                        @if($item->catatan_peserta)
                            <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded-xl mt-1 italic">
                                "{{ $item->catatan_peserta }}"
                            </p>
                        @endif

                        <!-- Bukti Pembayaran QRIS yang Diunggah Murid -->
                        @if($item->bukti_bayar)
                            <div class="pt-2 flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-700">Struk QRIS:</span>
                                <a 
                                    href="{{ route('vip.bukti', $item->id) }}" 
                                    target="_blank" 
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200 transition"
                                >
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                                    <span>Lihat Bukti Bayar Murid</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @else
                            <div class="pt-1 text-[11px] text-slate-400 italic">
                                Belum ada lampiran struk transfer.
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center space-x-2 w-full md:w-auto justify-end">
                        @if($item->status === 'menunggu_konfirmasi')
                            <button
                                type="button"
                                wire:click="batalkanSesi({{ $item->id }})"
                                wire:confirm="Yakin ingin menolak/membatalkan sesi VIP ini?"
                                class="px-3 py-2 rounded-xl bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100"
                            >
                                Tolak
                            </button>
                            <button wire:click="konfirmasiSesi({{ $item->id }})" class="px-4 py-2 rounded-xl bg-green-600 text-white text-xs font-bold hover:bg-green-700 shadow">
                                Konfirmasi & Jadwalkan Zoom
                            </button>
                        @elseif($item->status === 'terkonfirmasi')
                            @if(str_starts_with((string) $item->link_meeting, 'https://'))
                                <a href="{{ $item->link_meeting }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-purple-600 text-white text-xs font-bold hover:bg-purple-700 shadow">
                                    Buka Zoom Meeting &rarr;
                                </a>
                            @endif
                            <button wire:click="selesaikanSesi({{ $item->id }})" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                                Tandai Selesai
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $sesiList->links() }}
        </div>
    @endif
</div>
