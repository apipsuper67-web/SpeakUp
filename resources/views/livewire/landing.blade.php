<div x-data="{ mobileMenuOpen: false }">
    <!-- Floating Claymorphism Navbar (Responsif + Animated Hamburger di HP) -->
    <header class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
        <div class="clay-nav-pill px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 clay-icon clay-icon-white p-1.5">
                    <img src="{{ asset('images/logo.jpg') }}" alt="SpeakUp Logo" width="40" height="40" class="w-full h-full rounded-lg object-contain">
                </div>
                <span class="text-xl sm:text-2xl font-extrabold text-[#2D3142] tracking-tight">Speak<span class="text-[#5346D9]">Up</span></span>
            </div>
            
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center space-x-8 text-sm font-semibold text-[#4B5268]">
                <a href="#fitur" class="hover:text-[#7E74F1] transition">Fitur Unggulan</a>
                <a href="#cara-kerja" class="hover:text-[#7E74F1] transition">Cara Kerja</a>
            </nav>

            <!-- Desktop Action Buttons -->
            <div class="hidden md:flex items-center space-x-3">
                @auth
                    @if(auth()->user()->isMentor())
                        <a href="{{ route('mentor.dashboard') }}" class="px-5 py-2.5 clay-btn clay-btn-primary text-sm">Dashboard Mentor &rarr;</a>
                    @else
                        <a href="{{ route('peserta.beranda') }}" class="px-5 py-2.5 clay-btn clay-btn-primary text-sm">Dashboard Peserta &rarr;</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 clay-btn clay-btn-secondary text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 clay-btn clay-btn-primary text-sm">Daftar Sekarang</a>
                @endauth
            </div>

            <!-- Mobile Animated Morphing Hamburger Button -->
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                aria-label="Buka Menu"
                class="md:hidden w-11 h-11 clay-icon clay-icon-white flex flex-col items-center justify-center space-y-[5px] focus:outline-none active:scale-95"
            >
                <span class="hamburger-line" :class="mobileMenuOpen ? 'translate-y-[7.5px] rotate-45' : ''"></span>
                <span class="hamburger-line" :class="mobileMenuOpen ? 'opacity-0 scale-x-0' : 'w-4'"></span>
                <span class="hamburger-line" :class="mobileMenuOpen ? '-translate-y-[7.5px] -rotate-45' : ''"></span>
            </button>
        </div>

        <!-- Mobile Slide-Down Claymorphism Menu -->
        <div
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-3 scale-95"
            class="md:hidden mt-3 clay-card p-5 space-y-3"
        >
            <a href="#fitur" @click="mobileMenuOpen = false" class="clay-sidebar-link block px-4 py-3 text-sm font-bold text-[#2D3142]">Fitur Unggulan</a>
            <a href="#cara-kerja" @click="mobileMenuOpen = false" class="clay-sidebar-link block px-4 py-3 text-sm font-bold text-[#2D3142]">Cara Kerja</a>
            <div class="pt-3 border-t border-[#E6EAF5] flex flex-col space-y-2.5">
                @auth
                    @if(auth()->user()->isMentor())
                        <a href="{{ route('mentor.dashboard') }}" class="w-full py-3 text-center clay-btn clay-btn-primary text-sm">Dashboard Mentor &rarr;</a>
                    @else
                        <a href="{{ route('peserta.beranda') }}" class="w-full py-3 text-center clay-btn clay-btn-primary text-sm">Dashboard Peserta &rarr;</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="w-full py-3 text-center clay-btn clay-btn-secondary text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full py-3 text-center clay-btn clay-btn-primary text-sm">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
    <!-- Hero Section with Claymorphism & 3D Popout Effect -->
    <section class="relative pt-8 pb-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Copywriting & CTAs -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full clay-card-sm text-[#4F43CE] text-xs font-bold tracking-wide uppercase">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#5346D9] animate-pulse"></span>
                        <span>Platform Public Speaking #1 Berbasis AI</span>
                    </div>

                    <h1 class="text-4xl sm:text-6xl font-extrabold text-[#2D3142] tracking-tight leading-[1.15]">
                        Kuasai Panggung, Bicara Penuh <span class="text-[#5346D9]">Percaya Diri</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#4B5268] max-w-xl leading-relaxed">
                        SpeakUp mempertemukan Anda dengan mentor public speaking terbaik. Latihan dengan timer interaktif, perekam suara otomatis, dan evaluasi langsung dari Gemini AI serta feedback mentor ahli.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 pt-2">
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-8 py-4 clay-btn clay-btn-primary text-base">
                            Mulai Latihan Gratis
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#fitur" class="inline-flex justify-center items-center px-7 py-4 clay-btn clay-btn-secondary text-base">
                            Pelajari Fitur
                        </a>
                    </div>

                    <!-- Clay Micro Stats Tiles -->
                    <div class="grid grid-cols-3 gap-4 pt-6 max-w-lg">
                        <div class="clay-card-sm p-4 text-center">
                            <div class="text-2xl font-extrabold text-[#5346D9]">{{ $totalMentor > 0 ? $totalMentor : '3+' }}</div>
                            <div class="text-xs font-semibold text-[#4B5268] mt-0.5">Mentor Ahli</div>
                        </div>
                        <div class="clay-card-sm p-4 text-center">
                            <div class="text-2xl font-extrabold text-[#2563C9]">{{ $totalPeserta > 0 ? $totalPeserta : '100+' }}</div>
                            <div class="text-xs font-semibold text-[#4B5268] mt-0.5">Peserta Aktif</div>
                        </div>
                        <div class="clay-card-sm p-4 text-center">
                            <div class="text-2xl font-extrabold text-[#C24135]">AI Ready</div>
                            <div class="text-xs font-semibold text-[#4B5268] mt-0.5">Analisis Instan</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: 3D Popout Clay Card -->
                <div class="lg:col-span-5 relative perspective-1000 flex justify-center">
                    <div class="relative w-full max-w-md clay-card p-6 popout-3d">
                        
                        <!-- Top Bar Decorator -->
                        <div class="flex items-center justify-between pb-4 border-b border-[#E7EBF5]">
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-[#F6A69D]"></span>
                                <span class="w-3 h-3 rounded-full bg-[#FBD37A]"></span>
                                <span class="w-3 h-3 rounded-full bg-[#7ADFB0]"></span>
                            </div>
                            <span class="text-xs font-bold text-[#493DC4] bg-[#ECE8FF] px-3 py-1 rounded-full">Sesi Latihan Langsung</span>
                        </div>

                        <!-- 3D Clay Illustration Container (Custom Ultra-Crisp 3D Claymorphism Stage) -->
                        <div class="relative mt-6 rounded-3xl overflow-visible clay-lavender p-4">
                            <div class="relative overflow-hidden rounded-3xl clay-card-sm bg-gradient-to-br from-[#F7F6FF] via-[#EFECFF] to-[#E4F0FF] h-72 sm:h-80 flex flex-col items-center justify-center p-6">
                                <!-- Soft 3D Clay Ambient Spheres -->
                                <div class="absolute -top-6 -left-6 w-24 h-24 rounded-full bg-gradient-to-br from-[#B5ACFD] to-[#7E74F1] opacity-30 blur-md"></div>
                                <div class="absolute -bottom-8 -right-6 w-28 h-28 rounded-full bg-gradient-to-br from-[#9EC9FA] to-[#74B1F7] opacity-35 blur-md"></div>

                                <!-- Floating 3D Clay Soundwave + Studio Microphone SVG -->
                                <svg class="w-56 h-56 drop-shadow-[0_18px_24px_rgba(116,104,238,0.28)] hover:scale-105 transition duration-500" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="clayMicBody" x1="85" y1="35" x2="155" y2="145" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#A79DFD"/>
                                            <stop offset="0.55" stop-color="#7E74F1"/>
                                            <stop offset="1" stop-color="#5E52E5"/>
                                        </linearGradient>
                                        <linearGradient id="clayMicHighlight" x1="95" y1="42" x2="118" y2="120" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FFFFFF" stop-opacity="0.75"/>
                                            <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
                                        </linearGradient>
                                        <linearGradient id="clayStand" x1="75" y1="120" x2="165" y2="210" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FFFFFF"/>
                                            <stop offset="1" stop-color="#D8DDF0"/>
                                        </linearGradient>
                                        <linearGradient id="clayWaveBlue" x1="0" y1="0" x2="0" y2="1">
                                            <stop stop-color="#A8D4FF"/>
                                            <stop offset="1" stop-color="#69A8F6"/>
                                        </linearGradient>
                                        <linearGradient id="clayWavePeach" x1="0" y1="0" x2="0" y2="1">
                                            <stop stop-color="#FFCBC4"/>
                                            <stop offset="1" stop-color="#EC8F83"/>
                                        </linearGradient>
                                        <linearGradient id="clayWaveMint" x1="0" y1="0" x2="0" y2="1">
                                            <stop stop-color="#A5F0CD"/>
                                            <stop offset="1" stop-color="#54C992"/>
                                        </linearGradient>
                                    </defs>

                                    <!-- Soft Ground Shadow -->
                                    <ellipse cx="120" cy="212" rx="58" ry="11" fill="#7E74F1" fill-opacity="0.16"/>

                                    <!-- Left Floating 3D Clay Sound Waves -->
                                    <rect x="30" y="92" width="14" height="44" rx="7" fill="url(#clayWavePeach)"/>
                                    <rect x="33" y="96" width="4" height="16" rx="2" fill="#FFFFFF" fill-opacity="0.55"/>
                                    <rect x="52" y="72" width="16" height="82" rx="8" fill="url(#clayWaveBlue)"/>
                                    <rect x="56" y="77" width="4" height="28" rx="2" fill="#FFFFFF" fill-opacity="0.55"/>

                                    <!-- Right Floating 3D Clay Sound Waves -->
                                    <rect x="172" y="72" width="16" height="82" rx="8" fill="url(#clayWaveBlue)"/>
                                    <rect x="176" y="77" width="4" height="28" rx="2" fill="#FFFFFF" fill-opacity="0.55"/>
                                    <rect x="196" y="92" width="14" height="44" rx="7" fill="url(#clayWaveMint)"/>
                                    <rect x="199" y="96" width="4" height="16" rx="2" fill="#FFFFFF" fill-opacity="0.55"/>

                                    <!-- Clay Podium Base -->
                                    <rect x="76" y="190" width="88" height="20" rx="10" fill="url(#clayStand)" stroke="#FFFFFF" stroke-width="2"/>
                                    <rect x="112" y="158" width="16" height="36" rx="8" fill="url(#clayStand)"/>

                                    <!-- Clay Mic Cradle Arc -->
                                    <path d="M74 108C74 134 94.5 154 120 154C145.5 154 166 134 166 108" stroke="url(#clayStand)" stroke-width="12" stroke-linecap="round"/>
                                    <path d="M74 108C74 134 94.5 154 120 154C145.5 154 166 134 166 108" stroke="#FFFFFF" stroke-opacity="0.7" stroke-width="3" stroke-linecap="round"/>

                                    <!-- Main 3D Puffy Clay Microphone Capsule -->
                                    <rect x="88" y="34" width="64" height="104" rx="32" fill="url(#clayMicBody)"/>
                                    <!-- Specular Puffy Highlight -->
                                    <rect x="96" y="42" width="18" height="62" rx="9" fill="url(#clayMicHighlight)"/>
                                    <!-- Minimalist Clay Grille Lines -->
                                    <rect x="108" y="64" width="24" height="6" rx="3" fill="#FFFFFF" fill-opacity="0.45"/>
                                    <rect x="104" y="78" width="32" height="6" rx="3" fill="#FFFFFF" fill-opacity="0.45"/>
                                    <rect x="108" y="92" width="24" height="6" rx="3" fill="#FFFFFF" fill-opacity="0.45"/>

                                    <!-- Tiny Floating Clay Dots -->
                                    <circle cx="52" cy="48" r="7" fill="url(#clayWavePeach)"/>
                                    <circle cx="192" cy="54" r="9" fill="url(#clayWaveMint)"/>
                                </svg>
                            </div>

                            <!-- Floating Clay Badge (Bottom Left) -->
                            <div class="absolute -bottom-5 left-2 sm:-left-4 clay-card-sm px-4 py-3 flex items-center space-x-3">
                                <div class="w-10 h-10 clay-icon clay-icon-lavender">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase font-bold text-[#4B5268] tracking-wider">Deteksi Suara</div>
                                    <div class="text-xs font-bold text-[#2D3142]">Web Speech API</div>
                                </div>
                            </div>

                            <!-- Floating Clay Score Badge (Bottom Right, no overlap with header!) -->
                            <div class="absolute -top-4 right-2 sm:-right-4 clay-card-sm px-4 py-2.5 flex items-center space-x-2.5">
                                <div class="w-8 h-8 clay-icon clay-icon-lavender">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase font-bold text-[#4B5268]">Skor AI</div>
                                    <div class="text-sm font-extrabold text-[#493DC4]">92 / 100</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer Subtext -->
                        <div class="mt-9 text-center">
                            <p class="text-xs font-medium text-[#4B5268]">"Public speaking bukan bakat bawaan, melainkan kebiasaan yang dilatih."</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="py-16 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="inline-block text-xs font-bold tracking-widest uppercase text-[#493DC4] bg-[#ECE8FF] px-4 py-1.5 rounded-full">Keunggulan SpeakUp</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#2D3142]">Segalanya yang Anda Butuhkan untuk Menjadi Pembicara Hebat</h2>
                <p class="text-[#4B5268] text-sm sm:text-base">Kombinasi bimbingan mentor berpengalaman dan kecerdasan buatan Gemini AI.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-14">
                <!-- Fitur 1 (Lavender Clay Icon - Crisp SVG Mic) -->
                <div class="clay-card p-8 hover:-translate-y-1.5 transition duration-300">
                    <div class="w-14 h-14 clay-icon clay-icon-lavender mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#2D3142] mb-2">Speech Recognition & Audio</h3>
                    <p class="text-[#4B5268] text-sm leading-relaxed">
                        Latihan langsung dengan suara melalui Web Speech API sekaligus merekam audio asli agar mentor dapat mendengar intonasi Anda.
                    </p>
                </div>

                <!-- Fitur 2 (Sky Blue Clay Icon - Crisp SVG Sparkles AI) -->
                <div class="clay-card p-8 hover:-translate-y-1.5 transition duration-300">
                    <div class="w-14 h-14 clay-icon clay-icon-blue mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#2D3142] mb-2">Evaluasi Cerdas Gemini AI</h3>
                    <p class="text-[#4B5268] text-sm leading-relaxed">
                        Transkrip Anda dianalisis secara objektif mencakup kejelasan artikulasi, struktur pembuka & penutup, serta kesesuaian topik.
                    </p>
                </div>

                <!-- Fitur 3 (Peach Clay Icon - Crisp SVG Mentor Users) -->
                <div class="clay-card p-8 hover:-translate-y-1.5 transition duration-300">
                    <div class="w-14 h-14 clay-icon clay-icon-peach mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#2D3142] mb-2">Mentoring Personal & VIP</h3>
                    <p class="text-[#4B5268] text-sm leading-relaxed">
                        Mentor ahli membatasi kuota agar bimbingan intensif, dilengkapi kontak WhatsApp responsif dan sesi privat tatap muka via Zoom.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="py-16 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto space-y-3 mb-14">
                <span class="inline-block text-xs font-bold tracking-widest uppercase text-[#1D54B5] bg-[#D9ECFF] px-4 py-1.5 rounded-full">Langkah Mudah</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#2D3142]">4 Langkah Menuju Percaya Diri</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="clay-card p-6">
                    <div class="w-12 h-12 clay-icon clay-icon-lavender text-base font-extrabold mb-4">01</div>
                    <h3 class="font-bold text-[#2D3142] mb-1">Daftar Akun</h3>
                    <p class="text-xs text-[#4B5268] leading-relaxed">Pilih peran sebagai Peserta atau Mentor sesuai tujuan Anda.</p>
                </div>

                <div class="clay-card p-6">
                    <div class="w-12 h-12 clay-icon clay-icon-blue text-base font-extrabold mb-4">02</div>
                    <h3 class="font-bold text-[#2D3142] mb-1">Pilih Mentor</h3>
                    <p class="text-xs text-[#4B5268] leading-relaxed">Ajukan diri ke mentor pilihan sesuai bidang keahlian dan kuota.</p>
                </div>

                <div class="clay-card p-6">
                    <div class="w-12 h-12 clay-icon clay-icon-peach text-base font-extrabold mb-4">03</div>
                    <h3 class="font-bold text-[#2D3142] mb-1">Latihan Mandiri</h3>
                    <p class="text-xs text-[#4B5268] leading-relaxed">Akses materi mentor, mulai timer bicara, dan rekam pidato Anda.</p>
                </div>

                <div class="clay-card p-6">
                    <div class="w-12 h-12 clay-icon clay-icon-mint text-base font-extrabold mb-4">04</div>
                    <h3 class="font-bold text-[#2D3142] mb-1">Review & Tumbuh</h3>
                    <p class="text-xs text-[#4B5268] leading-relaxed">Dapatkan skor AI, catatan mentor, pantau grafik progres, dan beri ulasan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Claymorphism CTA Banner -->
    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="clay-lavender p-10 sm:p-14 text-center relative overflow-hidden">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#2D3142] mb-4">Siap Berbicara di Hadapan Ratusan Orang?</h2>
                <p class="text-[#2D3142] font-bold text-sm sm:text-base max-w-xl mx-auto mb-8">
                    <span class="font-extrabold text-[#4336B8]">GABUNG SEKARANG !!!</span> bersama peserta lainnya dan temukan mentor public speaking terbaik Anda hari ini.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 clay-btn clay-btn-primary text-sm">
                        Daftar Gratis Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 clay-btn clay-btn-secondary text-sm">
                        Masuk ke Akun Anda
                    </a>
                </div>
            </div>
        </div>
    </section>
    </main>
</div>
