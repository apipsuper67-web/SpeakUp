<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('peserta.daftar-mentor') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-purple-600 transition">
        &larr; Kembali ke Daftar Mentor
    </a>

    <!-- Alert Notifications -->
    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <span class="text-xl">🎉</span>
                <span class="font-semibold">{{ $pesanSukses }}</span>
            </div>
            <button wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800 text-lg font-bold">&times;</button>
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

    <!-- Profile Header Card -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center space-x-5">
                @if($mentor->profilMentor?->foto)
                    <img src="{{ asset('storage/' . $mentor->profilMentor->foto) }}" alt="{{ $mentor->nama }}" class="w-24 h-24 rounded-3xl object-cover border-4 border-white shadow-lg">
                @else
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-3xl shadow-lg">
                        {{ substr($mentor->nama, 0, 1) }}
                    </div>
                @endif
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-700">
                        {{ $mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }}
                    </span>
                    <h1 class="text-2xl font-black text-slate-900 mt-1">{{ $mentor->nama }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $mentor->profilMentor?->pendidikan ?? '-' }} &bull; Pengalaman {{ $mentor->profilMentor?->pengalaman_tahun ?? 0 }} Tahun
                    </p>
                </div>
            </div>

            <!-- Action Button & Status -->
            @php
                $vipTersedia = ! empty($mentor->profilMentor?->foto_qris) && ! empty($mentor->profilMentor?->link_zoom_vip);
                $vipMenunggu = $sesiVipSaya && $sesiVipSaya->status === 'menunggu_konfirmasi';
                $vipAktif = $sesiVipSaya && $sesiVipSaya->status === 'terkonfirmasi';
            @endphp
            <div class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">
                @if($pengajuan)
                    @if($pengajuan->status === 'aktif')
                        <div class="px-5 py-3 rounded-2xl bg-green-50 border border-green-200 text-green-700 font-bold text-sm text-center">
                            ✓ Anda adalah Murid Aktif
                        </div>
                    @elseif($pengajuan->status === 'pending')
                        <div class="px-5 py-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 font-bold text-sm text-center">
                            ⏳ Pengajuan Sedang Diproses
                        </div>
                    @elseif($pengajuan->status === 'ditolak')
                        @if($sisaKuota > 0)
                            <button
                                wire:click="ajukanMentor"
                                wire:loading.attr="disabled"
                                class="w-full sm:w-auto px-6 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm shadow-lg shadow-purple-500/25 transition"
                            >
                                Ajukan Ulang Bimbingan
                            </button>
                        @else
                            <div class="px-5 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 font-bold text-sm text-center">
                                ✕ Pengajuan Ditolak (Kuota Penuh)
                            </div>
                        @endif
                    @elseif($pengajuan->status === 'selesai')
                        <a wire:navigate href="{{ route('peserta.sertifikat', $pengajuan->id) }}" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm text-center shadow transition">
                            ✓ Selesai &bull; Lihat Sertifikat
                        </a>
                    @endif
                @else
                    @if($sisaKuota <= 0)
                        <button disabled class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-200 text-slate-400 font-bold text-sm cursor-not-allowed">
                            Kuota Mentor Penuh
                        </button>
                    @else
                        <button 
                            wire:click="ajukanMentor" 
                            wire:loading.attr="disabled"
                            class="w-full sm:w-auto px-7 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm shadow-lg shadow-purple-500/25 transition flex items-center justify-center space-x-2"
                        >
                            <span wire:loading.remove>Ajukan Bimbingan</span>
                            <span wire:loading>Mengirim...</span>
                        </button>
                    @endif
                @endif

                <!-- Tombol Booking Sesi VIP QRIS -->
                @if($vipMenunggu)
                    <div class="px-5 py-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 font-bold text-sm text-center">
                        ⏳ VIP Menunggu Verifikasi
                    </div>
                @elseif($vipAktif)
                    <div class="px-5 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-sm text-center">
                        ✓ Sesi VIP Terkonfirmasi
                    </div>
                @elseif($vipTersedia)
                    <button 
                        type="button" 
                        wire:click="$set('bukaModalVip', true)"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-700 text-white font-bold text-sm shadow-lg shadow-orange-500/25 transition flex items-center justify-center space-x-2"
                    >
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <span>Pesan Sesi VIP via QRIS</span>
                    </button>
                @else
                    <button
                        type="button"
                        disabled
                        title="Mentor belum melengkapi QRIS atau tautan ruang meeting"
                        class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 text-slate-400 font-bold text-xs cursor-not-allowed"
                    >
                        Layanan VIP Belum Tersedia
                    </button>
                @endif
            </div>
        </div>

        <!-- POV MURID: BANNER KONTAK WHATSAPP RESPONSIF (hanya tampil untuk murid aktif/selesai) -->
        @if($mentor->profilMentor?->no_wa && $pengajuan && in_array($pengajuan->status, ['aktif', 'selesai']))
            @php
                $noWaClean = preg_replace('/[^0-9]/', '', $mentor->profilMentor->no_wa);
                if (str_starts_with($noWaClean, '0')) {
                    $noWaClean = '62' . substr($noWaClean, 1);
                }
                $pesanWa = urlencode("Halo Mentor {$mentor->nama}, saya " . auth()->user()->nama . " (murid SpeakUp). Saya baru saja selesai melakukan sesi latihan / hendak memulai latihan, mohon kesediaannya untuk memberikan evaluasi & feedback langsung. Terima kasih!");
            @endphp

            <div class="mt-6 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-0.5">
                    <div class="flex items-center space-x-2 text-emerald-900 font-bold text-sm">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                        <span>Hubungi Mentor Langsung (Respons Cepat)</span>
                        <span class="text-[10px] bg-emerald-200 text-emerald-800 px-2 py-0.5 rounded-full font-bold">Online</span>
                    </div>
                    <p class="text-xs text-emerald-800">
                        Hindari jeda lama! Hubungi mentor sebelum mulai atau setelah selesai latihan agar dapat penilaian langsung.
                    </p>
                </div>

                <a 
                    href="https://wa.me/{{ $noWaClean }}?text={{ $pesanWa }}" 
                    target="_blank" 
                    rel="noopener noreferrer"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/25 transition flex items-center space-x-2 whitespace-nowrap self-stretch sm:self-auto justify-center"
                >
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2C6.504 2 2.008 6.496 2.008 12.023c0 1.766.461 3.49 1.337 5.012L2 22l5.106-1.339a9.97 9.97 0 004.925 1.298h.004c5.526 0 10.022-4.496 10.022-10.023C22.057 6.496 17.557 2 12.031 2zm5.844 14.155c-.248.698-1.445 1.334-1.999 1.416-.51.076-1.158.108-1.869-.118-.431-.137-.986-.32-1.693-.625-2.98-1.287-4.925-4.294-5.074-4.492-.149-.198-1.21-1.61-1.21-3.071 0-1.461.766-2.18 1.038-2.478.272-.298.594-.372.792-.372.198 0 .396.002.569.01.183.009.428-.07.669.51.248.595.841 2.056.915 2.205.074.149.124.322.025.52-.099.198-.149.322-.297.496-.149.173-.313.387-.446.52-.148.148-.303.31-.13.607.173.298.769 1.269 1.652 2.056 1.136 1.013 2.094 1.327 2.391 1.476.297.149.471.124.644-.074.173-.198.743-.867.941-1.165.198-.298.396-.248.669-.149.272.099 1.733.818 2.03.966.297.149.495.223.569.347.074.124.074.718-.174 1.416z"/></svg>
                    <span>Chat WhatsApp Mentor</span>
                    <span>&rarr;</span>
                </a>
            </div>
        @endif

        <!-- Meta Counters -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100 text-center">
            <div class="p-3 rounded-2xl bg-slate-50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Rating Rata-rata</span>
                <span class="text-base font-black text-slate-800">
                    {{ $mentor->ulasan_diterima_avg_rating ? number_format($mentor->ulasan_diterima_avg_rating, 1) . ' ★' : 'Belum ada' }}
                </span>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Ulasan</span>
                <span class="text-base font-black text-slate-800">{{ $mentor->ulasan_diterima_count }} Ulasan</span>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Sisa Kuota</span>
                <span class="text-base font-black {{ $sisaKuota > 0 ? 'text-green-600' : 'text-red-500' }}">
                    {{ $sisaKuota }} / {{ $kuotaMaks }}
                </span>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Tarif Sesi VIP</span>
                <span class="text-base font-black text-amber-600">
                    Rp {{ number_format($mentor->profilMentor?->tarif_vip ?? 150000, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <!-- POV MENTOR & PESERTA: KARTU LAYANAN VIP ZOOM FACE-TO-FACE -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border-2 border-amber-200 bg-gradient-to-tr from-amber-50/40 via-white to-orange-50/30 space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-amber-100">
            <div class="space-y-1">
                <div class="flex items-center space-x-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                        Mentoring VIP 1-on-1 via QRIS
                    </span>
                    @if($sesiVipSaya && $sesiVipSaya->status === 'terkonfirmasi')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-green-100 text-green-700">
                            ✓ Anda Murid VIP Aktif
                        </span>
                    @elseif($sesiVipSaya && $sesiVipSaya->status === 'menunggu_konfirmasi')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-200 text-amber-900">
                            ⏳ Menunggu Verifikasi Mentor
                        </span>
                    @endif
                </div>
                <h3 class="text-lg font-black text-slate-900">Belajar Privat Face to Face via Zoom dengan {{ $mentor->nama }}</h3>
                <p class="text-xs text-slate-600">
                    Pesan sesi bimbingan privat 1-on-1 via Zoom. Setelah memindai QRIS dan mengunggah bukti transfer, mentor akan memverifikasi pembayaran dan mengaktifkan tautan ruang meeting untuk Anda.
                </p>
            </div>
            <div class="text-right whitespace-nowrap">
                <span class="text-xs text-slate-400 block">Investasi:</span>
                <span class="text-2xl font-black text-amber-600">
                    Rp {{ number_format($mentor->profilMentor?->tarif_vip ?? 150000, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-500 block">/ Sesi 60 Menit</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="p-3 rounded-2xl bg-white/80 border border-amber-100">
                <span class="text-slate-400 block font-semibold text-[11px]">Jadwal Ketersediaan:</span>
                <span class="font-bold text-slate-800">{{ $mentor->profilMentor?->jadwal_vip ?: 'Fleksibel sesuai kesepakatan' }}</span>
            </div>
            <div class="p-3 rounded-2xl bg-white/80 border border-amber-100">
                <span class="text-slate-400 block font-semibold text-[11px]">Metode Pembayaran:</span>
                <span class="font-bold text-slate-800">QRIS (Gopay, OVO, Dana, BCA, dll)</span>
            </div>
            <div class="p-3 rounded-2xl bg-white/80 border border-amber-100 flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block font-semibold text-[11px]">Status Ruang Tatap Muka:</span>
                    @if($sesiVipSaya && $sesiVipSaya->status === 'terkonfirmasi')
                        <span class="font-bold text-green-700">Tautan Zoom Siap ({{ $sesiVipSaya->jadwal_sesi->format('d M, H:i') }})</span>
                    @elseif($sesiVipSaya && $sesiVipSaya->status === 'menunggu_konfirmasi')
                        <span class="font-bold text-amber-700">Menunggu Verifikasi ({{ $sesiVipSaya->jadwal_sesi->format('d M, H:i') }})</span>
                    @else
                        <span class="font-bold text-slate-500">Tersedia setelah diverifikasi mentor</span>
                    @endif
                </div>
                @if($sesiVipSaya && $sesiVipSaya->status === 'terkonfirmasi' && str_starts_with((string) $sesiVipSaya->link_meeting, 'https://'))
                    <a href="{{ $sesiVipSaya->link_meeting }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl text-xs font-bold hover:shadow transition flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                        <span>Masuk Zoom</span>
                    </a>
                @elseif($sesiVipSaya && $sesiVipSaya->status === 'menunggu_konfirmasi')
                    <button
                        type="button"
                        wire:click="batalkanSesiVip({{ $sesiVipSaya->id }})"
                        wire:confirm="Batalkan pesanan sesi VIP ini? Anda bisa memesan ulang dengan jadwal baru."
                        class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition shrink-0"
                    >
                        Batalkan
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL POPUP QRIS INSTAN & BOOKING VIP -->
    @if($bukaModalVip)
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-vip-title"
            x-data
            @keydown.escape.window="$wire.set('bukaModalVip', false)"
            @click.self="$wire.set('bukaModalVip', false)"
            class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
        >
            <div class="glass-card max-w-lg w-full rounded-3xl p-6 sm:p-8 bg-white border border-slate-100 shadow-2xl space-y-5 my-8">
                
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 id="modal-vip-title" class="text-base font-extrabold text-slate-900">Daftar Murid VIP 1-on-1 (Tatap Muka Zoom)</h3>
                        <p class="text-[11px] text-slate-400">Unggah bukti bayar QRIS untuk diverifikasi mentor</p>
                    </div>
                    <button type="button" aria-label="Tutup modal" wire:click="$set('bukaModalVip', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>

                @if($langkahBayar === 1)
                    <!-- LANGKAH 1: INFO JADWAL & TOPIK -->
                    <div class="space-y-4">
                        <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-xs text-amber-900 space-y-1">
                            <p><strong>Mentor:</strong> {{ $mentor->nama }}</p>
                            <p><strong>Total Biaya:</strong> <span class="text-sm font-black text-amber-700">Rp {{ number_format($mentor->profilMentor?->tarif_vip ?? 150000, 0, ',', '.') }}</span></p>
                            <p class="text-[11px] text-amber-800">Setelah scan QRIS dan mengunggah bukti transfer di langkah berikutnya, mentor akan memverifikasi dan mengaktifkan tautan Zoom VIP Anda.</p>
                        </div>

                        <div>
                            <label for="jadwalPilihan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Rencana Waktu Sesi Zoom</label>
                            <input 
                                type="datetime-local" 
                                id="jadwalPilihan" 
                                wire:model="jadwalPilihan" 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                            @error('jadwalPilihan') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="catatanSesi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Topik Bimbingan yang Diinginkan</label>
                            <textarea 
                                id="catatanSesi" 
                                wire:model="catatanSesi" 
                                rows="3" 
                                placeholder="Contoh: Bedah naskah presentasi tugas akhir, latihan intonasi, gestur tubuh..." 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                            ></textarea>
                            @error('catatanSesi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
                            <button type="button" wire:click="$set('bukaModalVip', false)" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">Batal</button>
                            <button type="button" wire:click="lanjutKePembayaran" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 text-white font-bold text-xs shadow-md flex items-center space-x-1.5">
                                <span>Lanjut ke Scan QRIS</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>
                @else
                    <!-- LANGKAH 2: SCAN QRIS PEMBAYARAN INSTAN -->
                    <div class="space-y-4 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                            Langkah 2: Pindai Barcode QRIS
                        </span>

                        <div class="p-4 rounded-3xl bg-slate-50 border-2 border-dashed border-amber-300 max-w-xs mx-auto">
                            @if($mentor->profilMentor?->foto_qris)
                                <img src="{{ asset('storage/' . $mentor->profilMentor->foto_qris) }}" alt="QRIS Mentor" class="w-56 h-56 object-contain mx-auto rounded-2xl shadow-sm">
                            @else
                                <div class="w-56 h-56 bg-white p-4 rounded-2xl shadow-sm flex flex-col items-center justify-center space-y-2 mx-auto text-center">
                                    <span class="text-xs font-bold text-red-600">QRIS Mentor Belum Tersedia</span>
                                    <span class="text-[11px] text-slate-500">Hubungi mentor untuk melengkapi kode QRIS sebelum melakukan pembayaran.</span>
                                </div>
                            @endif
                            <div class="mt-2 text-center">
                                <span class="text-xs text-slate-400 block">Total Nominal:</span>
                                <span class="text-xl font-black text-amber-600">Rp {{ number_format($mentor->profilMentor?->tarif_vip ?? 150000, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Unggah Bukti Transfer Wajib -->
                        <div class="text-left p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                Unggah Tangkapan Layar Bukti Transfer QRIS <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="file" 
                                wire:model.live="buktiTransfer" 
                                accept="image/*" 
                                class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200 cursor-pointer"
                            >
                            <span class="text-[11px] text-slate-400 block">
                                Format JPG/PNG struk bukti transfer dompet digital / mobile banking Anda.
                            </span>
                            @error('buktiTransfer')
                                <span class="text-xs text-red-500 font-bold block mt-1">{{ $message }}</span>
                            @enderror

                            <div wire:loading wire:target="buktiTransfer" class="text-xs text-amber-600 font-medium">
                                Mengunggah bukti transfer...
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <button type="button" wire:click="$set('langkahBayar', 1)" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs">
                                &larr; Kembali
                            </button>

                            <!-- Tombol disabilitas jika bukti bayar belum diupload -->
                            @if($buktiTransfer)
                                <button 
                                    type="button" 
                                    wire:click="konfirmasiPembayaranQris"
                                    class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold text-xs shadow-lg shadow-green-500/25 transition flex items-center space-x-1.5"
                                    wire:loading.attr="disabled"
                                >
                                    <span wire:loading.remove>✓ Kirim Bukti Bayar untuk Verifikasi</span>
                                    <span wire:loading>Mengirim Bukti Pembayaran...</span>
                                </button>
                            @else
                                <button 
                                    type="button" 
                                    disabled 
                                    title="Silakan unggah bukti transfer QRIS terlebih dahulu"
                                    class="px-6 py-2.5 rounded-xl bg-slate-200 text-slate-400 font-bold text-xs cursor-not-allowed flex items-center space-x-1.5"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                    <span>Unggah Bukti Bayar untuk Aktivasi</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    @endif

    <!-- Biodata & Reviews Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Bio & Keahlian -->
        <div class="lg:col-span-5 space-y-6">
            <div class="glass-card rounded-3xl p-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-3">Tentang Mentor</h3>
                <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                    {{ $mentor->profilMentor?->bio ?: 'Mentor belum menuliskan deskripsi profil lengkap.' }}
                </p>

                <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-400">Pendidikan:</span>
                        <span class="font-bold text-slate-700">{{ $mentor->profilMentor?->pendidikan ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-400">Pengalaman:</span>
                        <span class="font-bold text-slate-700">{{ $mentor->profilMentor?->pengalaman_tahun ?? 0 }} Tahun</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Daftar Ulasan -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Ulasan dari Peserta ({{ $mentor->ulasanDiterima->count() }})</h3>
                @if($pengajuan && in_array($pengajuan->status, ['aktif', 'selesai']))
                    <a href="{{ route('peserta.beri-ulasan', $mentor->id) }}" class="text-xs font-bold text-purple-600 hover:text-purple-700">
                        + Tulis Ulasan
                    </a>
                @endif
            </div>

            @if($mentor->ulasanDiterima->isEmpty())
                <div class="glass-card p-8 rounded-3xl text-center">
                    <div class="w-12 h-12 clay-icon clay-icon-lavender mx-auto mb-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </div>
                    <p class="text-xs text-slate-500">Belum ada ulasan untuk mentor ini.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($mentor->ulasanDiterima as $ulasan)
                        <div class="glass-card p-5 rounded-2xl border border-slate-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">{{ $ulasan->peserta->nama }}</span>
                                <div class="flex items-center text-amber-500 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $ulasan->rating ? '★' : '☆' }}</span>
                                    @endfor
                                    <span class="ml-1 text-slate-700 font-bold">({{ $ulasan->rating }})</span>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                "{{ $ulasan->komentar ?: 'Tidak ada komentar tertulis.' }}"
                            </p>
                            <span class="text-[10px] text-slate-400 block pt-1">
                                {{ $ulasan->created_at->diffForHumans() }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
