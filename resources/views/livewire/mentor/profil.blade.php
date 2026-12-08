<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengaturan Profil, QRIS & Layanan VIP</h1>
        <p class="text-sm text-slate-500">Sesuaikan informasi diri, unggah QRIS pembayaran, dan atur tarif sesi mentoring privat tatap muka via Zoom.</p>
    </div>

    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ $pesanSukses }}</span>
            </div>
            <button wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800">&times;</button>
        </div>
    @endif

    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
        <form wire:submit="simpanProfil" class="space-y-6">
            
            <!-- Foto Profil -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Foto Profil Mentor</label>
                <div class="flex items-center space-x-5">
                    @if($fotoBaru)
                        <img src="{{ $fotoBaru->temporaryUrl() }}" alt="Preview Foto" class="w-20 h-20 rounded-2xl object-cover border-2 border-purple-500 shadow-md">
                    @elseif($fotoLama)
                        <img src="{{ asset('storage/' . $fotoLama) }}" alt="Foto Lama" class="w-20 h-20 rounded-2xl object-cover border border-slate-200">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-purple-100 text-purple-700 font-bold flex items-center justify-center text-2xl">
                            {{ substr(auth()->user()->nama, 0, 1) }}
                        </div>
                    @endif

                    <div class="space-y-1">
                        <input type="file" wire:model="fotoBaru" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400">Format JPG, PNG maksimal 2MB</p>
                    </div>
                </div>
                @error('fotoBaru') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Bagian 1: Data Pokok Mentor -->
            <div class="border-t border-slate-100 pt-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center space-x-2">
                    <svg class="w-4 h-4 text-[#7E74F1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    <span>Informasi Umum & Kuota</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bidangKeahlian" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Bidang Keahlian</label>
                        <input 
                            type="text" 
                            id="bidangKeahlian" 
                            wire:model="bidangKeahlian" 
                            placeholder="Contoh: Storytelling & Pitching" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('bidangKeahlian') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="pengalamanTahun" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Pengalaman (Tahun)</label>
                        <input 
                            type="number" 
                            id="pengalamanTahun" 
                            wire:model="pengalamanTahun" 
                            min="0" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('pengalamanTahun') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="pendidikan" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Pendidikan / Gelar</label>
                        <input 
                            type="text" 
                            id="pendidikan" 
                            wire:model="pendidikan" 
                            placeholder="Contoh: S.I.Kom - Ilmu Komunikasi" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('pendidikan') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="kuotaMaks" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Kuota Maksimal Murid</label>
                        <input 
                            type="number" 
                            id="kuotaMaks" 
                            wire:model="kuotaMaks" 
                            min="1" 
                            max="50" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('kuotaMaks') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Bio Mentor</label>
                    <textarea 
                        id="bio" 
                        wire:model="bio" 
                        rows="3" 
                        placeholder="Deskripsikan pendekatan bimbingan Anda..." 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 leading-relaxed"
                    ></textarea>
                    @error('bio') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Bagian 2: Kontak WhatsApp Responsif -->
            <div class="border-t border-slate-100 pt-6">
                <div class="p-4 rounded-2xl bg-green-50 border border-green-200 mb-4">
                    <div class="flex items-center space-x-2 text-green-900 font-bold text-sm">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                        <span>Kontak Langsung untuk Murid (POV Responsif)</span>
                    </div>
                    <p class="text-xs text-green-800 mt-1">
                        Nomor ini dapat dihubungi murid aktif Anda melalui tombol WhatsApp sekali klik saat hendak mulai atau setelah selesai latihan.
                    </p>
                </div>

                <div>
                    <label for="noWa" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nomor WhatsApp Aktif</label>
                    <input 
                        type="text" 
                        id="noWa" 
                        wire:model="noWa" 
                        placeholder="Contoh: 081234567890 atau 6281234567890" 
                        class="w-full max-w-md px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                    >
                    @error('noWa') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Bagian 3: QRIS Pembayaran Instan & Layanan VIP (POV Penghasilan Mentor) -->
            <div class="border-t border-slate-100 pt-6">
                <div class="p-4 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 mb-4">
                    <div class="flex items-center space-x-2 text-amber-900 font-bold text-sm">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                        <span>QRIS Pembayaran Langsung & Mentoring VIP Tatap Muka (Zoom)</span>
                    </div>
                    <p class="text-xs text-amber-800 mt-1">
                        Unggah gambar kode QRIS Anda (Gopay/OVO/Dana/BCA/ShopeePay/Bank) serta tautan ruang meeting. Peserta VIP yang memindai QRIS dan mengunggah bukti transfer akan masuk ke menu Kelola Sesi VIP untuk Anda verifikasi sebelum tautan Zoom diaktifkan.
                    </p>
                </div>

                <!-- Upload Gambar QRIS -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200 space-y-3 mb-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Kode QRIS Pembayaran Anda</label>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        @if($qrisBaru)
                            <div class="p-3 bg-slate-50 rounded-2xl border border-dashed border-amber-400">
                                <img src="{{ $qrisBaru->temporaryUrl() }}" alt="Preview QRIS" class="w-36 h-36 object-contain rounded-xl shadow-sm">
                                <span class="text-[10px] text-amber-600 font-bold block text-center mt-1">Preview Baru</span>
                            </div>
                        @elseif($qrisLama)
                            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200">
                                <img src="{{ asset('storage/' . $qrisLama) }}" alt="QRIS Aktif" class="w-36 h-36 object-contain rounded-xl shadow-sm">
                                <span class="text-[10px] text-green-700 font-bold block text-center mt-1">QRIS Aktif</span>
                            </div>
                        @else
                            <div class="w-36 h-36 rounded-2xl bg-slate-100 text-slate-400 font-bold flex flex-col items-center justify-center text-xs border border-dashed border-slate-300 text-center p-3">
                                <svg class="w-7 h-7 mb-1.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/></svg>
                                <span>Belum Ada QRIS</span>
                            </div>
                        @endif

                        <div class="space-y-2 flex-1">
                            <input type="file" wire:model="qrisBaru" accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200 cursor-pointer">
                            <p class="text-[11px] text-slate-400 leading-relaxed">
                                Unggah barcode QRIS statis / dinamis Anda agar peserta dapat melakukan pembayaran instan dari dompet digital apa pun.
                            </p>
                            @error('qrisBaru') <span class="text-xs text-red-500 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tarifVip" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Tarif per Sesi Mentoring (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
                            <input 
                                type="number" 
                                id="tarifVip" 
                                wire:model="tarifVip" 
                                step="10000" 
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 font-bold text-slate-900"
                            >
                        </div>
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Tarif yang akan dibayar murid saat scan QRIS.</span>
                        @error('tarifVip') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="jadwalVip" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Ketersediaan Jadwal VIP</label>
                        <input 
                            type="text" 
                            id="jadwalVip" 
                            wire:model="jadwalVip" 
                            placeholder="Contoh: Setiap Sabtu & Minggu, 19.30 - 21.00 WIB" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('jadwalVip') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="linkZoomVip" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Link Ruang Meeting (Zoom / Google Meet)</label>
                    <input 
                        type="url" 
                        id="linkZoomVip" 
                        wire:model="linkZoomVip" 
                        placeholder="Contoh: https://zoom.us/j/123456789 atau https://meet.google.com/xyz-abcd" 
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                    >
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Wajib menggunakan domain resmi Zoom, Google Meet, atau Microsoft Teams. Tautan ini dibagikan ke murid VIP setelah Anda mengonfirmasi bukti transfer.</span>
                    @error('linkZoomVip') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button 
                    type="submit" 
                    class="px-8 py-3.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-sm shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40 hover:-translate-y-0.5 transition flex items-center space-x-2"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>Simpan Pengaturan Profil & QRIS VIP</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</div>
