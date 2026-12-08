<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('peserta.riwayat') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-purple-600 transition">
            &larr; Kembali ke Riwayat Latihan
        </a>
        @if($latihan->materi && ! $latihan->materi->trashed())
            <a href="{{ route('peserta.latihan', $latihan->materi_id) }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow">
                Latihan Ulang Materi Ini &rarr;
            </a>
        @endif
    </div>

    <!-- Header Latihan -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-700">
                    {{ $latihan->materi?->topik ?? 'Umum' }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2">{{ $latihan->materi?->judul ?? 'Materi Dihapus' }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Mentor: {{ $latihan->materi?->mentor?->nama ?? '-' }} &bull; Tanggal: {{ $latihan->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <!-- Score Pill -->
            <div class="glass-card px-6 py-4 rounded-2xl text-center border border-purple-100 bg-purple-50/50">
                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Perkiraan Skor AI</span>
                <div class="text-3xl font-black text-purple-700 mt-0.5">
                    {{ $latihan->skor !== null ? $latihan->skor : '-' }}
                    <span class="text-xs font-normal text-slate-400">/ 100</span>
                </div>
            </div>
        </div>

        <!-- Meta Bar -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6 pt-4 border-t border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block">Durasi Bicara:</span>
                <span class="font-bold text-slate-800">{{ $latihan->durasi_detik }} Detik (Target: {{ $latihan->materi?->target_durasi_detik ?? 0 }}s)</span>
            </div>
            <div>
                <span class="text-slate-400 block">Metode Input:</span>
                <span class="font-bold text-slate-800 inline-flex items-center gap-1.5 mt-0.5">
                    @if($latihan->sumber === 'suara')
                        <svg class="w-3.5 h-3.5 text-[#5B9BF3]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                        Suara
                    @else
                        <svg class="w-3.5 h-3.5 text-[#E58377]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Ketik Manual
                    @endif
                </span>
            </div>
            <div>
                <span class="text-slate-400 block">Status Feedback:</span>
                <span class="font-bold {{ $latihan->feedback->isNotEmpty() ? 'text-green-600' : 'text-amber-600' }}">
                    {{ $latihan->feedback->isNotEmpty() ? '✓ Mentor Sudah Menilai' : '⏳ Menunggu Feedback Mentor' }}
                </span>
            </div>
        </div>

        <!-- Rekaman Suara Pemutar Audio jika ada -->
        @if($latihan->audio_rekaman)
            <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                <span class="text-xs font-bold text-slate-700 block">🔊 Rekaman Suara Anda:</span>
                <audio controls preload="auto" class="w-full h-11 mt-1">
                    <source src="{{ route('audio.stream', $latihan->id) }}" type="audio/webm">
                    Peramban Anda tidak mendukung pemutar audio.
                </audio>
            </div>
        @endif
    </div>

    <!-- AI Evaluation Analysis Card -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-6">
        <div class="flex items-center space-x-2.5">
            <div class="w-9 h-9 clay-icon clay-icon-blue">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Hasil Analisis Gemini AI</h2>
        </div>

        @if($pesanAnalisis)
            <div class="p-3.5 rounded-2xl bg-purple-50 border border-purple-200 text-purple-800 text-xs font-semibold">
                {{ $pesanAnalisis }}
            </div>
        @endif

        @if($latihan->skor === null)
            <div class="p-6 rounded-2xl bg-amber-50/80 border border-amber-200 text-amber-800 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="font-bold mb-1">Analisis belum tersedia, coba lagi nanti.</div>
                    <p class="text-xs text-amber-700 leading-relaxed">
                        Server AI sempat sibuk saat sesi dikirim. Anda bisa langsung mencoba analisis ulang sekarang tanpa perlu merekam ulang.
                    </p>
                </div>
                <button
                    type="button"
                    wire:click="analisisUlang"
                    wire:loading.attr="disabled"
                    class="px-5 py-2.5 clay-btn clay-btn-primary text-xs whitespace-nowrap shrink-0 flex items-center justify-center space-x-2"
                >
                    <span wire:loading.remove wire:target="analisisUlang">Analisis Ulang dengan AI</span>
                    <span wire:loading wire:target="analisisUlang">Menganalisis...</span>
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kelebihan -->
                <div class="p-5 rounded-2xl bg-green-50/70 border border-green-200 space-y-2">
                    <div class="flex items-center space-x-2 text-green-800 font-bold text-sm">
                        <span>🌟</span>
                        <span>Kelebihan Pidato Anda</span>
                    </div>
                    <p class="text-xs text-green-900 leading-relaxed">
                        {{ $latihan->kelebihan }}
                    </p>
                </div>

                <!-- Saran Perbaikan -->
                <div class="p-5 rounded-2xl bg-indigo-50/70 border border-indigo-200 space-y-2">
                    <div class="flex items-center space-x-2 text-indigo-800 font-bold text-sm">
                        <span>💡</span>
                        <span>Saran Perbaikan</span>
                    </div>
                    <ul class="text-xs text-indigo-900 space-y-1.5 list-disc list-inside leading-relaxed">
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

            <p class="text-[11px] text-slate-400 italic">
                * Skor dan saran di atas dianalisis otomatis oleh kecerdasan buatan Gemini AI berdasarkan aspek kejelasan, struktur, dan kesesuaian topik.
            </p>
        @endif
    </div>

    <!-- Mentor Feedback Section -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-4">
        <div class="flex items-center space-x-2.5">
            <div class="w-9 h-9 clay-icon clay-icon-lavender">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Catatan Feedback dari Mentor</h2>
        </div>

        @if($latihan->feedback->isEmpty())
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <span class="text-3xl">📝</span>
                <p class="text-xs text-slate-500 mt-2">Mentor belum memberikan catatan feedback untuk sesi ini.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Mentor Anda dapat membaca transkrip serta mendengarkan rekaman suara Anda.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($latihan->feedback as $fb)
                    <div class="p-5 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-purple-900">{{ $fb->mentor->nama }} (Mentor)</span>
                            <span class="text-[10px] text-slate-400">{{ $fb->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                            {{ $fb->catatan }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Full Transcript View -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-3">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Transkrip Lengkap Latihan</h3>
        <div class="p-5 rounded-2xl bg-slate-50/80 text-xs text-slate-700 leading-relaxed border border-slate-200/70 whitespace-pre-line">
            {{ $latihan->transkrip }}
        </div>
    </div>
</div>
