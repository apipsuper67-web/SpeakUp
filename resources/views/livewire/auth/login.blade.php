<main class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full clay-card p-8 sm:p-10 relative">
        <div class="text-center mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-5 group">
                <div class="w-12 h-12 clay-icon clay-icon-white p-2">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo SpeakUp" width="40" height="40" class="w-full h-full rounded-lg object-contain">
                </div>
                <span class="text-3xl font-extrabold text-[#2D3142] tracking-tight">Speak<span class="text-[#5346D9]">Up</span></span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#2D3142]">Selamat Datang Kembali</h1>
            <p class="text-sm text-[#4B5268] mt-1">Masuk untuk melanjutkan latihan dan bimbingan Anda</p>
        </div>

        <form wire:submit="login" class="space-y-5">
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-2">Alamat Email</label>
                <input 
                    type="email" 
                    id="email" 
                    wire:model="email" 
                    placeholder="nama@email.com" 
                    class="w-full px-4 py-3.5 text-sm @error('email') ring-2 ring-red-400 @enderror"
                >
                @error('email')
                    <span class="text-xs text-red-500 font-semibold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#6A728A] mb-2">Kata Sandi</label>
                <input 
                    type="password" 
                    id="password" 
                    wire:model="password" 
                    placeholder="••••••••" 
                    class="w-full px-4 py-3.5 text-sm @error('password') ring-2 ring-red-400 @enderror"
                >
                @error('password')
                    <span class="text-xs text-red-500 font-semibold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="ingatSaya" class="rounded-md border-[#CBD3E6] text-[#7E74F1] focus:ring-[#7E74F1] h-4 w-4">
                    <span class="ml-2 text-xs text-[#6A728A] font-semibold">Ingat Saya</span>
                </label>
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 px-4 clay-btn clay-btn-primary text-sm flex items-center justify-center space-x-2"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove>Masuk ke Akun</span>
                <span wire:loading class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Memproses...
                </span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-[#E6EAF5] text-center">
            <p class="text-xs text-[#4B5268]">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="font-bold text-[#5346D9] hover:text-[#3E32B8] underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</main>
