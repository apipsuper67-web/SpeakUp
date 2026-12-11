<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal latihan public speaking SpeakUp dengan evaluasi Gemini AI dan bimbingan mentor ahli.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'SpeakUp Dashboard' }}">
    <meta property="og:description" content="Portal latihan public speaking SpeakUp dengan evaluasi Gemini AI dan bimbingan mentor ahli.">
    <meta property="og:image" content="{{ asset('images/logo.jpg') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <title>{{ $title ?? 'SpeakUp Dashboard' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" rel="stylesheet"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.clay-styles')
    @livewireStyles
</head>
<body
    x-data="{ sidebarOpen: false }"
    :class="sidebarOpen ? 'overflow-hidden lg:overflow-auto' : ''"
    @keydown.escape.window="sidebarOpen = false"
    class="bg-[#EEF1F9] text-[#2D3142] antialiased min-h-screen selection:bg-[#7E74F1] selection:text-white relative overflow-x-hidden"
>
    <!-- Subtle Pastel Ambient Glows -->
    <div class="fixed -top-24 right-1/4 w-[26rem] h-[26rem] bg-[#DDD6FE]/35 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 left-1/4 w-[24rem] h-[24rem] bg-[#D9ECFF]/40 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- ============================================================
         MOBILE TOP BAR (Hanya muncul di HP & Tablet < lg)
         ============================================================ -->
    <header class="lg:hidden sticky top-0 z-40 px-4 pt-3 pb-1">
        <div class="clay-nav-pill px-4 h-16 flex items-center justify-between">
            <!-- Animated Morphing Hamburger Button -->
            <button
                type="button"
                @click="sidebarOpen = !sidebarOpen"
                :aria-expanded="sidebarOpen.toString()"
                aria-label="Buka Menu Navigasi"
                class="w-11 h-11 clay-icon clay-icon-white flex flex-col items-center justify-center space-y-[5px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#7E74F1] active:scale-95"
            >
                <span class="hamburger-line" :class="sidebarOpen ? 'translate-y-[7.5px] rotate-45' : ''"></span>
                <span class="hamburger-line" :class="sidebarOpen ? 'opacity-0 scale-x-0' : 'w-4'"></span>
                <span class="hamburger-line" :class="sidebarOpen ? '-translate-y-[7.5px] -rotate-45' : ''"></span>
            </button>

            <!-- Brand Logo Center -->
            <a wire:navigate href="{{ auth()->user()->isMentor() ? route('mentor.dashboard') : route('peserta.beranda') }}" class="flex items-center space-x-2">
                <div class="w-9 h-9 clay-icon clay-icon-white p-1.5">
                    <img src="{{ asset('images/logo.jpg') }}" alt="SpeakUp Logo" class="w-full h-full rounded-lg object-contain">
                </div>
                <span class="text-lg font-extrabold text-[#2D3142] tracking-tight">Speak<span class="text-[#7E74F1]">Up</span></span>
            </a>

            <!-- Circular Clay Avatar -->
            <a wire:navigate href="{{ auth()->user()->isMentor() ? route('mentor.profil') : route('peserta.profil') }}" aria-label="Profil Saya" class="w-10 h-10 clay-avatar flex items-center justify-center font-extrabold text-sm select-none">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </a>
        </div>
    </header>

    <!-- ============================================================
         MOBILE BACKDROP OVERLAY (Fade Smooth)
         ============================================================ -->
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-250"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-[#2D3142]/30 backdrop-blur-sm lg:hidden"
    ></div>

    <!-- ============================================================
         MAIN SHELL: LEFT SIDEBAR + CONTENT AREA
         ============================================================ -->
    <div class="min-h-screen flex">

        <!-- LEFT CLAYMORPHISM SIDEBAR (Fixed on Desktop, Smooth Drawer on Mobile) -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-72 p-4 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] lg:sticky lg:top-0 lg:h-screen shrink-0"
        >
            <div class="h-full clay-card flex flex-col justify-between p-5 overflow-y-auto">
                <div>
                    <!-- Sidebar Brand & Close Button (Mobile) -->
                    <div class="flex items-center justify-between pb-5 border-b border-[#E6EAF5]">
                        <a wire:navigate href="{{ auth()->user()->isMentor() ? route('mentor.dashboard') : route('peserta.beranda') }}" class="flex items-center space-x-3">
                            <div class="w-11 h-11 clay-icon clay-icon-white p-1.5">
                                <img src="{{ asset('images/logo.jpg') }}" alt="SpeakUp Logo" class="w-full h-full rounded-lg object-contain">
                            </div>
                            <div>
                                <span class="text-xl font-extrabold text-[#2D3142] tracking-tight block leading-none">Speak<span class="text-[#7E74F1]">Up</span></span>
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ auth()->user()->isMentor() ? 'bg-[#ECE8FF] text-[#6458E6]' : 'bg-[#D9ECFF] text-[#3B82D6]' }}">
                                    Portal {{ auth()->user()->isMentor() ? 'Mentor' : 'Peserta' }}
                                </span>
                            </div>
                        </a>

                        <!-- Mobile Close Button inside Drawer -->
                        <button
                            type="button"
                            @click="sidebarOpen = false"
                            aria-label="Tutup Menu"
                            class="lg:hidden w-9 h-9 clay-icon clay-icon-white text-[#6D62E8] hover:scale-105"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Navigation Menu List -->
                    <div class="mt-5">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#949DB6]">Menu Utama</span>
                        <nav class="mt-2.5 space-y-1.5">
                            @if(auth()->user()->isPeserta())
                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.beranda') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.beranda') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                    <span>Beranda</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.daftar-mentor') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.daftar-mentor*') || request()->routeIs('peserta.detail-mentor*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                                    <span>Cari Mentor</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.mentor-saya') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.mentor-saya*') || request()->routeIs('peserta.beri-ulasan*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    <span>Mentor Saya</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.daftar-materi') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.daftar-materi*') || request()->routeIs('peserta.latihan*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                                    <span>Materi & Latihan</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.riwayat') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.riwayat*') || request()->routeIs('peserta.hasil-latihan*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Riwayat</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.progres') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.progres*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                                    <span>Progres</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('peserta.profil') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('peserta.profil*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Profil Saya</span>
                                </a>
                            @else
                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.dashboard') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.dashboard') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                                    <span>Dashboard</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.pengajuan-masuk') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.pengajuan-masuk') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z"/></svg>
                                    <span>Pengajuan Masuk</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.murid-aktif') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.murid-aktif*') || request()->routeIs('mentor.detail-latihan*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Murid Aktif</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.kelola-materi') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.kelola-materi*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                    <span>Kelola Materi</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.kelola-vip') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.kelola-vip*') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                                    <span>Sesi VIP Zoom</span>
                                </a>

                                <a wire:navigate @click="sidebarOpen = false" href="{{ route('mentor.profil') }}" class="clay-sidebar-link flex items-center space-x-3 px-3.5 py-3 text-sm font-semibold {{ request()->routeIs('mentor.profil') ? 'clay-nav-active' : 'text-[#5C647E]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Profil & Kuota</span>
                                </a>
                            @endif
                        </nav>
                    </div>
                </div>

                <!-- Sidebar Footer: User Profile & Logout -->
                <div class="pt-4 mt-6 border-t border-[#E6EAF5] space-y-3">
                    <a wire:navigate @click="sidebarOpen = false" href="{{ auth()->user()->isMentor() ? route('mentor.profil') : route('peserta.profil') }}" class="clay-card-sm p-3 flex items-center space-x-3">
                        <div class="w-10 h-10 clay-avatar flex items-center justify-center font-extrabold text-sm shrink-0">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-extrabold text-[#2D3142] truncate">{{ auth()->user()->nama }}</div>
                            <div class="text-[10px] text-[#7B839E] truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-2xl text-xs font-bold clay-btn-danger flex items-center justify-center space-x-2 transition hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar dari Akun</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT COLUMN -->
        <div class="flex-1 min-w-0 flex flex-col">
            <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 clay-page-enter">
                {{ $slot }}
            </main>

            <!-- Clay Footer -->
            <footer class="mt-auto px-4 sm:px-6 lg:px-8 pb-6 pt-2">
                <div class="max-w-6xl mx-auto clay-card-sm px-5 py-3.5 flex flex-col sm:flex-row items-center justify-between text-xs text-[#7B839E] space-y-1.5 sm:space-y-0">
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('images/logo.jpg') }}" alt="SpeakUp" class="w-5 h-5 rounded-md object-contain">
                        <span>&copy; {{ date('Y') }} <strong class="text-[#2D3142]">SpeakUp</strong> &bull; Platform Latihan Public Speaking</span>
                    </div>
                    <div>
                        <span>Laravel 13 &bull; Livewire &bull; Gemini AI</span>
                    </div>
                </div>
            </footer>
        </div>

    </div>

    @livewireScripts
</body>
</html>
