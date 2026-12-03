<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full clay-card p-8 sm:p-10 relative">
        <div class="text-center mb-7">
            <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-4 group">
                <div class="w-12 h-12 clay-icon clay-icon-white p-2">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo SpeakUp" class="w-full h-full rounded-lg object-contain">
                </div>
                <span class="text-3xl font-extrabold text-[#2D3142] tracking-tight">Speak<span class="text-[#7E74F1]">Up</span></span>
            </a>
            <h2 class="text-2xl font-extrabold text-[#2D3142]">Buat Akun Baru</h2>
            <p class="text-sm text-[#7B839E] mt-1">Gabung sekarang dan mulai perjalanan public speaking Anda</p>
        </div>

        <form wire:submit="register" class="space-y-4">
            <!-- Pilihan Role Clay Tiles -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-2.5">Pilih Peran Anda</label>
                <div class="grid grid-cols-2 gap-3.5">
                    <label class="cursor-pointer p-4 flex flex-col items-center justify-center text-center transition {{ $role === 'peserta' ? 'clay-lavender text-[#5E52E5] scale-[1.02]' : 'clay-card-sm text-[#6A728A]' }}">
                        <input type="radio" wire:model.live="role" value="peserta" class="sr-only">
                        <div class="w-11 h-11 clay-icon {{ $role === 'peserta' ? 'clay-icon-lavender' : 'clay-icon-white' }} mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z"/></svg>
                        </div>
                        <span class="text-xs font-extrabold">Peserta</span>
                        <span class="text-[10px] text-[#7B839E] mt-0.5">Ingin berlatih</span>
                    </label>

                    <label class="cursor-pointer p-4 flex flex-col items-center justify-center text-center transition {{ $role === 'mentor' ? 'clay-lavender text-[#5E52E5] scale-[1.02]' : 'clay-card-sm text-[#6A728A]' }}">
                        <input type="radio" wire:model.live="role" value="mentor" class="sr-only">
                        <div class="w-11 h-11 clay-icon {{ $role === 'mentor' ? 'clay-icon-lavender' : 'clay-icon-white' }} mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                        </div>
                        <span class="text-xs font-extrabold">Mentor</span>
                        <span class="text-[10px] text-[#7B839E] mt-0.5">Ingin membimbing</span>
                    </label>
                </div>
                @error('role')
                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nama -->
            <div>
                <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-1.5">Nama Lengkap</label>
                <input 
                    type="text" 
                    id="nama" 
                    wire:model="nama" 
                    placeholder="Contoh: Budi Pratama" 
                    class="w-full px-4 py-3 text-sm @error('nama') ring-2 ring-red-400 @enderror"
                >
                @error('nama')
                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-1.5">Alamat Email</label>
                <input 
                    type="email" 
                    id="email" 
                    wire:model="email" 
                    placeholder="nama@email.com" 
                    class="w-full px-4 py-3 text-sm @error('email') ring-2 ring-red-400 @enderror"
                >
                @error('email')
                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-1.5">Kata Sandi</label>
                <input 
                    type="password" 
                    id="password" 
                    wire:model="password" 
                    placeholder="Minimal 6 karakter" 
                    class="w-full px-4 py-3 text-sm @error('password') ring-2 ring-red-400 @enderror"
                >
                @error('password')
                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-1.5">Konfirmasi Kata Sandi</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    wire:model="password_confirmation" 
                    placeholder="Ulangi kata sandi" 
                    class="w-full px-4 py-3 text-sm"
                >
            </div>

            <button 
                type="submit" 
                class="w-full mt-2 py-3.5 px-4 clay-btn clay-btn-primary text-sm flex items-center justify-center space-x-2"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Daftar Sekarang</span>
                <span wire:loading class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Mendaftarkan...
                </span>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#E6EAF5] text-center">
            <p class="text-xs text-[#7B839E]">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-[#7E74F1] hover:text-[#5B4FD6] underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
