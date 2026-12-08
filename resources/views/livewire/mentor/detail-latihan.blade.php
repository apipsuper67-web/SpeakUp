<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('mentor.dashboard') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-purple-600 transition">
            &larr; Kembali ke Dashboard Mentor
        </a>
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

    <!-- Header Sesi Latihan Murid -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-700">
                    {{ $latihan->materi?->topik ?? 'Umum' }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2">{{ $latihan->materi?->judul ?? 'Materi Dihapus' }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Murid: <strong>{{ $latihan->peserta?->nama ?? '-' }}</strong> ({{ $latihan->peserta?->email ?? '-' }}) &bull; Sesi: {{ $latihan->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div class="glass-card px-6 py-4 rounded-2xl text-center border border-purple-100 bg-purple-50/50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Perkiraan Skor AI</span>
                <div class="text-3xl font-black text-purple-700 mt-0.5">
                    {{ $latihan->skor !== null ? $latihan->skor : '-' }}
                    <span class="text-xs font-normal text-slate-400">/ 100</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6 pt-4 border-t border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block">Durasi Aktual:</span>
                <span class="font-bold text-slate-800">{{ $latihan->durasi_detik }} Detik (Target: {{ $latihan->materi?->target_durasi_detik ?? 0 }}s)</span>
            </div>
            <div>
                <span class="text-slate-400 block">Sumber Masukan:</span>
                <span class="font-bold text-slate-800 inline-flex items-center gap-1.5 mt-0.5">
                    @if($latihan->sumber === 'suara')
                        <svg class="w-3.5 h-3.5 text-[#5B9BF3]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                        Suara
                    @else
                        <svg class="w-3.5 h-3.5 text-[#E58377]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Teks Manual
                    @endif
                </span>
            </div>
        </div>

        <!-- Pemutar Rekaman Suara Murid untuk Mentor -->
        @if($latihan->audio_rekaman)
            <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                <div class="flex items-center space-x-2 text-xs font-bold text-purple-900">
                    <span>🔊 Dengarkan Rekaman Suara Murid:</span>
                    <span class="text-[10px] bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">Audio Asli</span>
                </div>
                <audio controls preload="auto" class="w-full h-11 mt-1">
                    <source src="{{ route('audio.stream', $latihan->id) }}" type="audio/webm">
                    Peramban Anda tidak mendukung pemutar audio.
                </audio>
            </div>
        @else
            <div class="mt-4 pt-4 border-t border-slate-100 text-[11px] text-slate-400">
                ℹ️ Sesi ini tidak menyertakan rekaman file audio langsung (atau diinput sebagai teks manual).
            </div>
        @endif
    </div>

    <!-- Analisis AI (Referensi Mentor) -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-4">
        <div class="flex items-center space-x-2.5">
            <div class="w-9 h-9 clay-icon clay-icon-blue">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
            </div>
            <h2 class="text-base font-bold text-slate-900">Analisis Otomatis Gemini AI (Sebagai Referensi)</h2>
        </div>

        @if($latihan->skor !== null)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-green-50/70 border border-green-200 space-y-1">
                    <span class="text-xs font-bold text-green-800">🌟 Kelebihan:</span>
                    <p class="text-xs text-green-900 leading-relaxed">{{ $latihan->kelebihan }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200 space-y-1">
                    <span class="text-xs font-bold text-indigo-800">💡 Saran AI:</span>
                    <ul class="text-xs text-indigo-900 space-y-1 list-disc list-inside">
                        @if(is_array($latihan->saran))
                            @foreach($latihan->saran as $srn)
                                <li>{{ $srn }}</li>
                            @endforeach
                        @else
                            <li>{{ $latihan->saran }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Analisis AI tidak tersedia untuk sesi sebelumnya.</p>
        @endif
    </div>

    <!-- Transkrip Pidato Murid -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-3">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Transkrip Pidato yang Disampaikan Murid</h3>
        <div class="p-5 rounded-2xl bg-slate-50/80 text-xs text-slate-700 leading-relaxed border border-slate-200/70 whitespace-pre-line">
            {{ $latihan->transkrip }}
        </div>
    </div>

    <!-- Form Tulis Feedback Mentor -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border-2 border-purple-200 space-y-4">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 clay-icon clay-icon-lavender shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">Catatan Bimbingan & Feedback Mentor</h3>
                <p class="text-xs text-slate-500">Tuliskan apresiasi, koreksi artikulasi, intonasi, atau tips khusus untuk murid ini.</p>
            </div>
        </div>

        <form wire:submit="simpanFeedback" class="space-y-4 mt-2">
            <div>
                <textarea 
                    wire:model="catatan" 
                    rows="5" 
                    placeholder="Contoh: Pembukaan sudah sangat menarik perhatian audiens, namun intonasi di bagian akhir sedikit terlalu cepat. Coba beri jeda 2 detik sebelum masuk ke call to action..." 
                    class="w-full p-4 rounded-2xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 leading-relaxed font-sans"
                ></textarea>
                @error('catatan')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end">
                <button 
                    type="submit" 
                    class="px-8 py-3.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-sm shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40 hover:-translate-y-0.5 transition flex items-center space-x-2"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>Kirim Feedback ke Murid</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</div>
