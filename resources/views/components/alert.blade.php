@if(session('success') || session('error') || session('info') || session('warning') || (isset($errors) && $errors->any()))
<div class="fixed top-20 right-4 z-50 max-w-md w-full space-y-3 pointer-events-none" x-data="{ show: true }">
    @if(session('success'))
    <div x-show="show" x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="pointer-events-auto p-4 rounded-xl border border-emerald-500/30 bg-slate-900/95 backdrop-blur-md shadow-2xl shadow-emerald-950/40 flex items-start space-x-3">
        <div class="flex-shrink-0 text-emerald-400 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="flex-1 text-sm text-slate-200">
            <p class="font-semibold text-emerald-300">Berhasil!</p>
            <p class="mt-0.5">{{ session('success') }}</p>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div x-show="show" x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="pointer-events-auto p-4 rounded-xl border border-rose-500/30 bg-slate-900/95 backdrop-blur-md shadow-2xl shadow-rose-950/40 flex items-start space-x-3">
        <div class="flex-shrink-0 text-rose-400 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="flex-1 text-sm text-slate-200">
            <p class="font-semibold text-rose-300">Terjadi Kesalahan</p>
            <p class="mt-0.5">{{ session('error') }}</p>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    @if(session('info'))
    <div x-show="show" x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="pointer-events-auto p-4 rounded-xl border border-sky-500/30 bg-slate-900/95 backdrop-blur-md shadow-2xl shadow-sky-950/40 flex items-start space-x-3">
        <div class="flex-shrink-0 text-sky-400 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="flex-1 text-sm text-slate-200">
            <p class="font-semibold text-sky-300">Informasi</p>
            <p class="mt-0.5">{{ session('info') }}</p>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div x-show="show" x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="pointer-events-auto p-4 rounded-xl border border-amber-500/30 bg-slate-900/95 backdrop-blur-md shadow-2xl shadow-amber-950/40 flex items-start space-x-3">
        <div class="flex-shrink-0 text-amber-400 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="flex-1 text-sm text-slate-200">
            <p class="font-semibold text-amber-300">Mohon periksa data formulir:</p>
            <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs text-slate-300">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endif
</div>
@endif
