<header x-data="{ mobileOpen: false, profileDropdown: false }" class="sticky top-0 z-40 w-full backdrop-blur-xl bg-slate-950/80 border-b border-slate-800/80 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            <!-- Brand Logo -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('welcome') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 via-amber-400 to-yellow-300 p-0.5 shadow-lg shadow-amber-500/20 group-hover:shadow-amber-500/40 transition duration-300 flex items-center justify-center">
                        <div class="w-full h-full bg-slate-950 rounded-[10px] flex items-center justify-center">
                            <span class="font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-yellow-300 text-lg tracking-tighter">C++</span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-amber-400 transition">CELEP</span>
                        <span class="text-[10px] uppercase tracking-wider text-slate-400 -mt-1 font-medium">Interactive C++</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                <a href="{{ route('welcome') }}" 
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('welcome') ? 'text-amber-400 bg-amber-500/10' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                    Home
                </a>
                
                @auth
                <a href="{{ route('materi.1.1') }}" 
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->is('materi*') ? 'text-amber-400 bg-amber-500/10' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                    Ruang Belajar
                </a>
                @endauth

                <a href="{{ route('premium') }}" 
                   class="relative px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('premium') ? 'text-amber-400 bg-amber-500/10' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                    Fitur Premium
                    <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold uppercase rounded-md bg-gradient-to-r from-amber-500 to-yellow-400 text-slate-950 shadow-sm">
                        PRO
                    </span>
                </a>

                @auth
                    @if(Auth::user()->isPremium)
                    <a href="{{ route('materi.ujianAkhir') }}" 
                       class="px-3.5 py-2 text-sm font-semibold rounded-lg text-emerald-400 hover:bg-emerald-500/10 transition">
                        Ujian Akhir
                    </a>
                    @endif
                @endauth
            </nav>

            <!-- Right Area: Profile / Auth Actions -->
            <div class="hidden md:flex items-center space-x-3">
                @auth
                    {{-- Status Badge --}}
                    @if(Auth::user()->isPremium)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/10 text-amber-400 border border-amber-400/30 shadow-sm shadow-amber-500/10">
                            <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 1l2.928 6.088 6.572.955-4.75 4.63 1.121 6.547L10 16.12l-5.871 3.1 1.12-6.547-4.75-4.63 6.572-.955L10 1z" clip-rule="evenodd" />
                            </svg>
                            PRO MEMBER
                        </span>
                    @else
                        <a href="{{ route('premium') }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-800 text-slate-300 hover:text-amber-300 border border-slate-700 transition">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            Free Plan · <span class="text-amber-400 font-semibold">Upgrade</span>
                        </a>
                    @endif

                    {{-- Admin Shortcut --}}
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-amber-300 bg-amber-950/60 border border-amber-500/40 hover:bg-amber-900/60 transition shadow-sm">
                            <span>⚡</span>
                            <span>Admin Panel</span>
                        </a>
                    @endif

                    {{-- User Profile Dropdown --}}
                    <div class="relative" @click.outside="profileDropdown = false">
                        <button @click="profileDropdown = !profileDropdown" 
                                class="flex items-center space-x-2.5 p-1.5 pl-3 rounded-full bg-slate-900 hover:bg-slate-800 border border-slate-700/80 transition focus:outline-none focus:ring-2 focus:ring-amber-500/40">
                            <span class="text-xs font-semibold text-slate-200 truncate max-w-[120px]">
                                {{ Auth::user()->first_name ?? Auth::user()->name }}
                            </span>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 to-yellow-400 text-slate-950 font-bold flex items-center justify-center text-xs shadow-inner">
                                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                            </div>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="profileDropdown" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-64 rounded-2xl bg-slate-900 border border-slate-800 shadow-2xl py-2 z-50 text-slate-300 divide-y divide-slate-800"
                             style="display: none;">
                            
                            <div class="px-4 py-3">
                                <p class="text-xs text-slate-400">Masuk sebagai</p>
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-400 truncate mt-0.5">{{ Auth::user()->email }}</p>
                            </div>

                            <div class="py-1.5">
                                <a href="{{ route('profile') }}" class="flex items-center space-x-2.5 px-4 py-2 text-sm hover:bg-slate-800/80 hover:text-white transition">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Profil & Dashboard</span>
                                </a>
                                @if(Auth::user()->isPremium)
                                <a href="{{ route('sertifikat.download') }}" class="flex items-center space-x-2.5 px-4 py-2 text-sm text-emerald-400 hover:bg-emerald-500/10 transition">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                    <span>Unduh Sertifikat</span>
                                </a>
                                @endif
                            </div>

                            <div class="py-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-2.5 px-4 py-2 text-sm text-rose-400 hover:bg-rose-500/10 transition text-left">
                                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth

                @guest
                    <a href="{{ route('signin') }}" class="text-sm font-semibold text-slate-300 hover:text-white px-3.5 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('signup') }}" 
                       class="inline-flex items-center justify-center px-4 py-2 text-sm font-bold rounded-xl text-slate-950 bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 transition duration-300 shadow-md shadow-amber-500/20 hover:shadow-amber-500/35">
                        Mulai Belajar Gratis
                    </a>
                @endguest
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center md:hidden">
                <button @click="mobileOpen = !mobileOpen" 
                        class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500/40">
                    <svg class="w-6 h-6" x-show="!mobileOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg class="w-6 h-6" x-show="mobileOpen" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden bg-slate-950/95 border-b border-slate-800 px-4 pt-2 pb-6 space-y-2 backdrop-blur-2xl"
         style="display: none;">
        
        <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-slate-300 hover:text-white hover:bg-slate-900">
            Home
        </a>
        @auth
        <a href="{{ route('materi.1.1') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-slate-300 hover:text-white hover:bg-slate-900">
            Ruang Belajar
        </a>
        @endauth
        <a href="{{ route('premium') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-amber-400 hover:bg-slate-900">
            Fitur Premium (PRO)
        </a>

        @auth
            <div class="pt-4 border-t border-slate-800 space-y-2">
                <div class="px-3 py-1 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400">{{ Auth::user()->email }}</p>
                    </div>
                    @if(Auth::user()->isPremium)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/40">PRO</span>
                    @endif
                </div>
                <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-xl text-sm text-slate-300 hover:bg-slate-900">
                    Profil Saya
                </a>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm text-amber-300 hover:bg-amber-950/40 font-bold">
                    ⚡ Admin Panel
                </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-rose-400 hover:bg-rose-500/10">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        @endauth

        @guest
            <div class="pt-4 border-t border-slate-800 grid grid-cols-2 gap-2">
                <a href="{{ route('signin') }}" class="flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-300 bg-slate-900 hover:bg-slate-800 text-center">
                    Masuk
                </a>
                <a href="{{ route('signup') }}" class="flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-bold text-slate-950 bg-amber-400 hover:bg-amber-300 text-center">
                    Daftar
                </a>
            </div>
        @endguest
    </div>
</header>
