<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Materi Latihan</h1>
            <p class="text-sm text-slate-500">Buat studi kasus, teks pidato, dan topik latihan untuk murid-murid aktif Anda.</p>
        </div>

        @if(! $isCreating && ! $isEditing)
            <button wire:click="buatBaru" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-purple-500/20 transition flex items-center space-x-1.5 self-start">
                <span>+ Buat Materi Baru</span>
            </button>
        @endif
    </div>

    <!-- Alert Sukses -->
    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ $pesanSukses }}</span>
            </div>
            <button wire:click="$set('pesanSukses', null)" class="text-green-600 hover:text-green-800">&times;</button>
        </div>
    @endif

    <!-- Form Tambah / Edit Materi (Modal / Card) -->
    @if($isCreating || $isEditing)
        <div class="glass-card rounded-3xl p-6 sm:p-8 border-2 border-purple-200 space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">
                    {{ $isEditing ? 'Edit Materi Latihan' : 'Form Materi Latihan Baru' }}
                </h2>
                <button wire:click="batal" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                    &times; Batal
                </button>
            </div>

            <form wire:submit="simpan" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Judul -->
                    <div>
                        <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Judul Materi</label>
                        <input 
                            type="text" 
                            id="judul" 
                            wire:model="judul" 
                            placeholder="Contoh: Pitching Ide Bisnis 2 Menit" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('judul')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Topik -->
                    <div>
                        <label for="topik" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Topik Utama</label>
                        <input 
                            type="text" 
                            id="topik" 
                            wire:model="topik" 
                            placeholder="Contoh: Pitching, Pidato Persuasif, Storytelling" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        @error('topik')
                            <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Target Durasi -->
                <div>
                    <label for="targetDurasiDetik" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Target Durasi Bicara (Detik)</label>
                    <div class="flex items-center space-x-3 max-w-xs">
                        <input 
                            type="number" 
                            id="targetDurasiDetik" 
                            wire:model="targetDurasiDetik" 
                            min="30" 
                            step="10" 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >
                        <span class="text-xs text-slate-500 font-medium">({{ floor($targetDurasiDetik / 60) }}m {{ $targetDurasiDetik % 60 }}s)</span>
                    </div>
                    @error('targetDurasiDetik')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Isi Panduan / Naskah -->
                <div>
                    <label for="isi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Isi Panduan / Naskah Latihan Murid</label>
                    <textarea 
                        id="isi" 
                        wire:model="isi" 
                        rows="6" 
                        placeholder="Tuliskan instruksi latihan, poin-poin yang wajib disampaikan murid, atau naskah contoh..." 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 leading-relaxed font-sans"
                    ></textarea>
                    @error('isi')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button type="button" wire:click="batal" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow transition">
                        {{ $isEditing ? 'Perbarui Materi' : 'Simpan & Terbitkan' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Daftar Materi List -->
    @if($materiList->isEmpty())
        <div class="glass-card p-12 rounded-3xl text-center">
            <div class="w-16 h-16 clay-icon clay-icon-peach mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Materi Dibuat</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Buat materi pertama agar murid aktif Anda dapat mulai berlatih pidato.</p>
            <button wire:click="buatBaru" class="inline-flex px-5 py-2.5 rounded-xl bg-purple-600 text-white font-bold text-xs shadow hover:bg-purple-700">
                Buat Materi Sekarang
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($materiList as $materi)
                <div class="glass-card rounded-3xl p-6 flex flex-col justify-between hover:shadow-xl transition border border-slate-100">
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

                        <h3 class="text-base font-bold text-slate-900">{{ $materi->judul }}</h3>
                        
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $materi->isi }}
                        </p>

                        <div class="pt-3 border-t border-slate-100 text-xs text-slate-400 flex items-center justify-between">
                            <span>Total Latihan Murid:</span>
                            <span class="font-bold text-slate-800">{{ $materi->latihan_count }} Kali</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <button wire:click="hapus({{ $materi->id }})" wire:confirm="Yakin ingin menghapus materi ini?" class="px-4 py-2.5 clay-btn clay-btn-danger text-xs">
                            Hapus
                        </button>
                        <button wire:click="edit({{ $materi->id }})" class="px-5 py-2.5 clay-btn clay-btn-primary text-xs">
                            Edit Materi
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $materiList->links() }}
        </div>
    @endif
</div>
