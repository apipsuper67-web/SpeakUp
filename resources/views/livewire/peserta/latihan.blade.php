<div class="max-w-4xl mx-auto space-y-6" x-data="latihanKomponen()">
    <!-- Header Materi -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-700">
                    {{ $materi->topik }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2">{{ $materi->judul }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Mentor: {{ $materi->mentor->nama }} &bull; Target Durasi: <strong>{{ floor($materi->target_durasi_detik / 60) }}m {{ $materi->target_durasi_detik % 60 }}s</strong>
                </p>
            </div>
            
            <a href="{{ route('peserta.daftar-materi') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
                &larr; Ganti Materi
            </a>
        </div>

        <!-- Instruksi / Isi Materi -->
        <div class="mt-6 p-4 rounded-2xl bg-purple-50/60 border border-purple-100 text-xs text-slate-700 leading-relaxed">
            <span class="font-bold text-purple-900 block mb-1">Panduan / Naskah Latihan:</span>
            {{ $materi->isi }}
        </div>
    </div>

    <!-- Timer Besar & Kontrol Suara -->
    <div class="glass-card rounded-3xl p-8 border border-white text-center space-y-6">
        
        <!-- Big Digital Timer (Claymorphism Lavender Pill) -->
        <div class="inline-block px-6 sm:px-12 py-5 sm:py-6 clay-lavender">
            <div class="text-4xl sm:text-7xl font-mono font-black tracking-widest text-[#5E52E5]" x-text="formatWaktu(detik)">
                00:00
            </div>
            <div class="text-[11px] uppercase font-bold tracking-widest text-[#6A728A] mt-1">
                Waktu Berlatih
            </div>
        </div>

        <!-- Browser Support Notice for Web Speech API -->
        <div x-show="!speechSupported" class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs max-w-md mx-auto">
            ⚠️ Web Speech API tidak didukung penuh di browser ini (Disarankan Google Chrome). Rekaman audio dan pengetikan manual tetap dapat digunakan.
        </div>

        <!-- Mic Error Alert -->
        <div x-show="micError" x-cloak class="p-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs max-w-md mx-auto" x-text="micError"></div>

        <!-- Tombol Aksi Timer & Rekam -->
        <div class="flex flex-wrap items-center justify-center gap-4">
            <!-- Tombol Mulai -->
            <button 
                type="button" 
                x-show="!isBerjalan" 
                @click="mulaiLatihan()"
                class="px-8 py-4 rounded-2xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-extrabold text-base shadow-xl shadow-purple-500/25 transition flex items-center space-x-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                <span>Mulai Rekam & Latihan</span>
            </button>

            <!-- Tombol Berhenti -->
            <button 
                type="button" 
                x-show="isBerjalan" 
                x-cloak
                @click="berhentiLatihan()"
                class="px-8 py-4 rounded-2xl clay-btn-danger text-white font-extrabold text-base transition flex items-center space-x-2 animate-pulse"
            >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/></svg>
                <span>Selesaikan Rekaman</span>
            </button>

            <!-- Tombol Reset -->
            <button 
                type="button" 
                x-show="detik > 0 && !isBerjalan" 
                x-cloak
                @click="resetLatihan()"
                class="px-5 py-4 clay-btn clay-btn-secondary text-sm transition"
            >
                Ulangi
            </button>
        </div>

        <div x-show="isBerjalan && isRecordingAudio" x-cloak class="flex items-center justify-center space-x-2 text-xs font-bold text-red-600">
            <span class="w-3 h-3 rounded-full bg-red-600 animate-ping"></span>
            <span>Merekam audio langsung & mentranskrip suara... Berbicaralah dengan jelas.</span>
        </div>
        <div x-show="isBerjalan && !isRecordingAudio" x-cloak class="flex items-center justify-center space-x-2 text-xs font-bold text-amber-700">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            <span>Timer berjalan (mode teks manual — mikrofon tidak aktif).</span>
        </div>

        <!-- Audio Player Preview setelah selesai rekam -->
        <div x-show="audioUrl && !isBerjalan" x-cloak class="max-w-md mx-auto p-4 rounded-2xl bg-purple-50 border border-purple-200 space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-purple-900">
                <span>Dengarkan Rekaman Suara Anda</span>
                <span class="text-[10px] text-green-700 bg-green-100 px-2 py-0.5 rounded-full">Terekam</span>
            </div>
            <audio :src="audioUrl" controls class="w-full h-10 mt-1"></audio>
        </div>
    </div>

    <!-- Transkrip Box (Speech-to-Text / Manual) -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Transkrip Pidato Latihan</h3>
                <p class="text-xs text-slate-500">Otomatis terisi dari suara Anda, dan dapat disunting atau disempurnakan.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-700" x-text="'Sumber: ' + (sumberLive === 'suara' ? 'Suara' : 'Teks')"></span>
        </div>

        <textarea 
            x-model="transkripLive" 
            rows="6" 
            placeholder="Transkrip otomatis muncul di sini saat Anda berbicara melalui mikrofon..." 
            class="w-full p-4 rounded-2xl border border-slate-200 bg-white/80 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 leading-relaxed font-sans"
        ></textarea>
        @error('transkrip')
            <span class="text-xs text-red-500 block">{{ $message }}</span>
        @enderror
        @error('durasiDetik')
            <span class="text-xs text-red-500 block">{{ $message }}</span>
        @enderror
        @if($pesanError)
            <span class="text-xs text-red-500 font-semibold block">{{ $pesanError }}</span>
        @endif

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="text-xs text-slate-400">
                Tips: Rekaman audio akan tersimpan aman dan hanya bisa didengar Anda serta mentor Anda.
            </span>

            <button 
                type="button" 
                @click="kirimKeServer()"
                :disabled="isSubmitting"
                class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-sm shadow-lg shadow-purple-500/25 transition flex items-center justify-center space-x-2"
                wire:loading.attr="disabled"
            >
                <span x-show="!isSubmitting" wire:loading.remove>Kirim & Evaluasi Gemini AI</span>
                <span x-show="isSubmitting" x-cloak class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Mengunggah & Menganalisis...
                </span>
            </button>
        </div>
    </div>
</div>

<script>
function latihanKomponen() {
    return {
        detik: 0,
        intervalId: null,
        isBerjalan: false,
        isRecordingAudio: false,
        isSubmitting: false,
        speechSupported: false,
        recognition: null,
        mediaRecorder: null,
        mediaStream: null,
        audioChunks: [],
        audioBlob: null,
        audioUrl: null,
        stopRecorderPromise: null,
        uploadPromise: null,
        micError: null,
        sumberLive: 'teks',
        transkripLive: '',
        
        init() {
            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (SpeechRec) {
                this.speechSupported = true;
                this.recognition = new SpeechRec();
                this.recognition.lang = 'id-ID';
                this.recognition.continuous = true;
                this.recognition.interimResults = true;

                this.recognition.onresult = (event) => {
                    let fullText = '';
                    for (let i = 0; i < event.results.length; ++i) {
                        fullText += event.results[i][0].transcript + ' ';
                    }
                    this.transkripLive = fullText.trim();
                    this.sumberLive = 'suara';
                };

                this.recognition.onerror = () => {};
            }
        },

        async mulaiLatihan() {
            this.micError = null;
            this.isBerjalan = true;
            this.audioChunks = [];
            this.uploadPromise = null;
            
            // Stopwatch lokal (tanpa spam request Livewire tiap detik)
            this.intervalId = setInterval(() => {
                this.detik++;
            }, 1000);

            // Web Speech API
            if (this.speechSupported && this.recognition) {
                try {
                    this.recognition.start();
                } catch (e) {}
            }

            // MediaRecorder (Merekam Audio Asli Murid)
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                try {
                    this.mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    this.mediaRecorder = new MediaRecorder(this.mediaStream);
                    this.mediaRecorder.ondataavailable = (event) => {
                        if (event.data.size > 0) {
                            this.audioChunks.push(event.data);
                        }
                    };
                    let resolveStop;
                    this.stopRecorderPromise = new Promise((resolve) => {
                        resolveStop = resolve;
                    });
                    this.mediaRecorder.onstop = () => {
                        this.isRecordingAudio = false;
                        if (this.audioUrl) {
                            URL.revokeObjectURL(this.audioUrl);
                        }
                        this.audioBlob = new Blob(this.audioChunks, { type: 'audio/webm' });
                        this.audioUrl = URL.createObjectURL(this.audioBlob);

                        const file = new File([this.audioBlob], 'rekaman_' + Date.now() + '.webm', { type: 'audio/webm' });
                        this.uploadPromise = new Promise((resolve) => {
                            this.$wire.upload('audioFile', file, () => resolve(true), () => {
                                this.micError = 'Gagal mengunggah file rekaman audio. Transkrip tetap dapat dikirim.';
                                resolve(false);
                            });
                        });
                        if (resolveStop) resolveStop();
                    };
                    this.mediaRecorder.start();
                    this.isRecordingAudio = true;
                } catch (err) {
                    this.isRecordingAudio = false;
                    this.stopRecorderPromise = null;
                    this.micError = 'Izin mikrofon ditolak browser. Aktifkan izin mikrofon atau ketik transkrip secara manual.';
                }
            }
        },

        berhentiLatihan() {
            this.isBerjalan = false;
            this.isRecordingAudio = false;
            if (this.intervalId) {
                clearInterval(this.intervalId);
                this.intervalId = null;
            }
            if (this.speechSupported && this.recognition) {
                try {
                    this.recognition.stop();
                } catch (e) {}
            }
            if (this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                this.mediaRecorder.stop();
            }
            if (this.mediaStream) {
                this.mediaStream.getTracks().forEach((track) => track.stop());
                this.mediaStream = null;
            }
        },

        resetLatihan() {
            this.berhentiLatihan();
            if (this.audioUrl) {
                URL.revokeObjectURL(this.audioUrl);
            }
            this.detik = 0;
            this.transkripLive = '';
            this.sumberLive = 'teks';
            this.micError = null;
            this.audioChunks = [];
            this.audioBlob = null;
            this.audioUrl = null;
            this.stopRecorderPromise = null;
            this.uploadPromise = null;
        },

        async kirimKeServer() {
            if (this.isSubmitting) return;
            this.isSubmitting = true;

            try {
                if (this.isBerjalan) {
                    this.berhentiLatihan();
                }

                if (this.stopRecorderPromise) {
                    await this.stopRecorderPromise;
                    this.stopRecorderPromise = null;
                }

                if (this.uploadPromise) {
                    await this.uploadPromise;
                }

                const durasiFinal = this.detik > 0 ? this.detik : 1;
                await this.$wire.set('durasiDetik', durasiFinal, false);
                await this.$wire.set('transkrip', this.transkripLive, false);
                await this.$wire.set('sumber', this.sumberLive, false);
                await this.$wire.simpanLatihan();
            } finally {
                this.isSubmitting = false;
            }
        },

        formatWaktu(totalDetik) {
            const m = Math.floor(totalDetik / 60).toString().padStart(2, '0');
            const s = (totalDetik % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        }
    }
}
</script>
