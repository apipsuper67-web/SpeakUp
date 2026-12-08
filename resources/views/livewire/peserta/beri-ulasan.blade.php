<div class="max-w-2xl mx-auto space-y-6">
    <a href="{{ route('peserta.mentor-saya') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-purple-600 transition">
        &larr; Kembali ke Mentor Saya
    </a>

    @if($pesanSukses)
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span>✓</span>
                <span>{{ $pesanSukses }}</span>
            </div>
            <a href="{{ route('peserta.detail-mentor', $mentor->id) }}" class="font-bold underline text-xs">Lihat Profil Mentor</a>
        </div>
    @endif

    <div class="glass-card rounded-3xl p-8 border border-white">
        <!-- Mentor Info -->
        <div class="flex items-center space-x-4 pb-6 border-b border-slate-100">
            @if($mentor->profilMentor?->foto)
                <img src="{{ asset('storage/' . $mentor->profilMentor->foto) }}" alt="{{ $mentor->nama }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
            @else
                <div class="w-16 h-16 rounded-2xl bg-purple-600 text-white font-black flex items-center justify-center text-xl">
                    {{ substr($mentor->nama, 0, 1) }}
                </div>
            @endif
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">{{ $mentor->nama }}</h2>
                <p class="text-xs text-slate-500">{{ $mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }}</p>
            </div>
        </div>

        <!-- Review Form -->
        <form wire:submit="simpanUlasan" class="space-y-6 mt-6">
            <!-- Rating Star Selector -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Penilaian Anda (Bintang 1 sampai 5)</label>
                <div class="flex items-center space-x-2">
                    @for($i = 1; $i <= 5; $i++)
                        <button 
                            type="button" 
                            wire:click="$set('rating', {{ $i }})"
                            aria-label="Beri rating {{ $i }} bintang"
                            class="text-3xl transition transform hover:scale-110 {{ $i <= $rating ? 'text-amber-400' : 'text-slate-300' }}"
                        >
                            ★
                        </button>
                    @endfor
                    <span class="ml-2 text-sm font-bold text-slate-700">({{ $rating }} dari 5 Bintang)</span>
                </div>
                @error('rating')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Komentar -->
            <div>
                <label for="komentar" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Ulasan & Catatan Pengalaman Anda</label>
                <textarea 
                    id="komentar" 
                    wire:model="komentar" 
                    rows="4" 
                    placeholder="Ceritakan bagaimana mentor membantu latihan vokal, artikulasi, atau kepercayaan diri Anda..."
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                ></textarea>
                @error('komentar')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-sm shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40 hover:-translate-y-0.5 transition flex items-center justify-center space-x-2"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Simpan Ulasan</span>
                <span wire:loading>Menyimpan...</span>
            </button>
        </form>
    </div>
</div>
