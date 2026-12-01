<nav x-data="{ open: false }" class="bg-gradient-to-r from-[#1e3a8a] via-[#0d9488] to-[#0f172a] sticky top-0 z-50 shadow-lg border-b border-emerald-400/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center">
                <a class="flex items-center gap-3 group">
                    <div class="h-10 w-10 bg-emerald-400 rounded-xl flex items-center justify-center shadow-[0_0_15px_rgba(52,211,153,0.5)] group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6 text-[#0f172a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black text-white leading-none tracking-tight">CENTRALISED CHILD REHABILITATION</span>
                        <span class="text-[10px] text-emerald-300 font-bold tracking-[0.3em] uppercase opacity-90">SYSTEM</span>
                    </div>
                </a>
            </div>

            <div class="hidden sm:flex sm:items-center gap-6">
                <div class="px-4 py-1 bg-emerald-400/10 text-emerald-300 text-[11px] font-black rounded-full border border-emerald-400/30 uppercase tracking-widest">
                    {{ Auth::user()->getRoleNames()->first() ?? 'Authorized' }}
                </div>

                <!-- Pure Alpine Dropdown - No x-dropdown component needed -->
                <div class="relative" x-data="{ dropOpen: false }">
                    <button @click="dropOpen = !dropOpen"
                        class="flex items-center gap-3 py-1 px-2 rounded-xl hover:bg-white/10 transition-all focus:outline-none border border-transparent hover:border-white/20">
                        <div class="text-right">
                            <div class="text-sm font-bold text-white tracking-wide">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-emerald-200/70 font-medium">{{ Auth::user()->email }}</div>
                        </div>
                        <div class="h-10 w-10 rounded-full border-2 border-emerald-400 p-0.5 shadow-md shadow-emerald-900/40">
                            <img class="h-full w-full rounded-full object-cover"
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=065f46&background=34d399&bold=true"
                                alt="">
                        </div>
                    </button>

                    <div x-show="dropOpen"
                        @click.outside="dropOpen = false"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 z-50">

                        <div class="px-4 py-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                            User Settings
                        </div>

                        <div class="border-t border-gray-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>