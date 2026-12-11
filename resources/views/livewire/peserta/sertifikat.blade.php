<div class="max-w-5xl mx-auto space-y-6">
    <!-- Action Bar (Disembunyikan saat cetak / simpan PDF) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 print:hidden">
        <a wire:navigate href="{{ route('peserta.mentor-saya') }}" class="inline-flex items-center text-xs font-semibold text-[#4B5268] hover:text-[#5346D9] transition">
            &larr; Kembali ke Mentor Saya
        </a>
        <button
            type="button"
            onclick="window.print()"
            class="px-6 py-3 clay-btn clay-btn-primary text-xs sm:text-sm inline-flex items-center justify-center space-x-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
            <span>Cetak / Simpan Sertifikat (PDF)</span>
        </button>
    </div>

    <!-- Lembar Sertifikat Resmi SpeakUp -->
    <div id="sertifikat-speakup" class="bg-white rounded-3xl p-6 sm:p-12 shadow-2xl border-4 border-[#5346D9]/20 relative overflow-hidden print:shadow-none print:rounded-none print:border-2">
        <!-- Ornamen Sudut -->
        <div class="absolute top-0 left-0 w-36 h-36 bg-gradient-to-br from-[#ECE8FF] to-transparent rounded-br-full pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-36 h-36 bg-gradient-to-tl from-[#D9ECFF] to-transparent rounded-tl-full pointer-events-none"></div>

        <!-- Bingkai Dalam -->
        <div class="relative border-2 border-dashed border-[#5346D9]/35 rounded-2xl p-6 sm:p-10 text-center space-y-6">
            <!-- Header Brand Platform -->
            <div class="flex flex-col items-center space-y-2">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo SpeakUp" width="44" height="44" class="w-11 h-11 rounded-xl object-contain border border-slate-200 p-1 bg-white">
                    <div class="text-left">
                        <span class="text-2xl font-extrabold text-[#2D3142] tracking-tight block leading-none">Speak<span class="text-[#5346D9]">Up</span></span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#4B5268]">Platform Pelatihan Public Speaking Berbasis AI</span>
                    </div>
                </div>
                <span class="inline-block mt-2 px-4 py-1 rounded-full bg-[#ECE8FF] text-[#493DC4] text-[11px] font-extrabold uppercase tracking-widest">
                    Sertifikat Kelulusan Program Mentoring
                </span>
            </div>

            <!-- Judul Sertifikat -->
            <div class="space-y-1">
                <p class="text-xs uppercase tracking-[0.25em] font-bold text-[#4B5268]">Diberikan Dengan Bangga Kepada</p>
                <h1 class="text-3xl sm:text-5xl font-black text-[#2D3142] tracking-tight pt-1">
                    {{ $pengajuan->peserta->nama }}
                </h1>
                <div class="w-40 h-1 bg-gradient-to-r from-[#5346D9] via-[#2563C9] to-[#187A4F] mx-auto rounded-full mt-3"></div>
            </div>

            <!-- Deskripsi Pencapaian -->
            <p class="text-sm sm:text-base text-[#4B5268] max-w-2xl mx-auto leading-relaxed">
                Atas keberhasilannya menyelesaikan program pelatihan dan bimbingan public speaking bidang
                <strong class="text-[#2D3142]">{{ $pengajuan->mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }}</strong>
                di platform <strong class="text-[#5346D9]">SpeakUp</strong> di bawah bimbingan langsung mentor
                <strong class="text-[#2D3142]">{{ $pengajuan->mentor->nama }}</strong>.
            </p>

            <!-- Ringkasan Statistik Capaian -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl mx-auto pt-2">
                <div class="p-3.5 rounded-2xl bg-[#F6F8FE] border border-[#E6EAF5]">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Total Sesi Latihan</span>
                    <span class="text-lg font-black text-[#5346D9]">{{ $totalSesi }} Sesi</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F6F8FE] border border-[#E6EAF5]">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Rata-rata Skor AI</span>
                    <span class="text-lg font-black text-[#187A4F]">{{ $rataSkor !== null ? $rataSkor . ' / 100' : 'Lulus' }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F6F8FE] border border-[#E6EAF5]">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#4B5268] block">Tanggal Kelulusan</span>
                    <span class="text-sm font-extrabold text-[#2D3142]">{{ $pengajuan->updated_at->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <!-- Tanda Tangan & Identitas Platform -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-8 border-t border-[#E6EAF5] max-w-2xl mx-auto text-center">
                <div class="space-y-1">
                    <div class="h-10 flex items-end justify-center">
                        <span class="text-lg font-extrabold italic text-[#5346D9]">SpeakUp Official</span>
                    </div>
                    <div class="w-44 h-px bg-slate-300 mx-auto"></div>
                    <p class="text-xs font-extrabold text-[#2D3142] pt-1">Tim Manajemen SpeakUp</p>
                    <p class="text-[11px] text-[#4B5268]">Platform Pelatihan Public Speaking AI</p>
                </div>

                <div class="space-y-1">
                    <div class="h-10 flex items-end justify-center">
                        <span class="text-base font-bold italic text-[#2D3142]">{{ $pengajuan->mentor->nama }}</span>
                    </div>
                    <div class="w-44 h-px bg-slate-300 mx-auto"></div>
                    <p class="text-xs font-extrabold text-[#2D3142] pt-1">{{ $pengajuan->mentor->nama }}</p>
                    <p class="text-[11px] text-[#4B5268]">Mentor Pembimbing ({{ $pengajuan->mentor->profilMentor?->bidang_keahlian ?? 'Public Speaking' }})</p>
                </div>
            </div>

            <!-- Footer Nomor Sertifikat -->
            <div class="pt-4 text-[11px] text-[#4B5268] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>No. Sertifikat: <strong class="font-mono text-[#2D3142]">{{ $nomorSertifikat }}</strong></span>
                <span>Diterbitkan resmi oleh <strong>SpeakUp</strong></span>
            </div>
        </div>
    </div>

    <style>
        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }
            aside, header, footer {
                display: none !important;
            }
            body {
                background: #FFFFFF !important;
            }
            main {
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</div>
