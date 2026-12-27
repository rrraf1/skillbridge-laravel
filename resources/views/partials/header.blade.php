<header x-data="{ mobileOpen: false, careerOpen: false }" class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">

        {{-- Brand Logo --}}
        <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" class="flex items-center gap-2.5 group shrink-0">
            <div class="p-2 bg-gradient-to-tr from-blue-600 to-emerald-500 rounded-xl text-white group-hover:rotate-3 transition-transform shadow-sm">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <span class="text-lg font-black tracking-tight text-slate-900">
                SkillBridge <span class="text-xs font-black uppercase text-blue-600 border border-blue-500/20 px-1.5 py-0.5 rounded-md ml-0.5 bg-blue-50">SMK</span>
            </span>
        </a>

        {{-- Global Search Bar (Desktop) --}}
        <form action="{{ route('search') }}" method="GET" class="hidden lg:flex items-center flex-1 max-w-sm">
            <div class="relative w-full">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari lowongan, modul, portofolio..."
                    class="w-full pl-9 pr-4 py-2 text-xs font-medium bg-slate-100 border border-transparent focus:border-blue-500 focus:bg-white rounded-2xl outline-none transition-all"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>

        {{-- Desktop Navigation --}}
        <nav class="hidden md:flex items-center gap-2">
            @auth
                @php($role = auth()->user()->role)

                <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                    Dashboard
                </a>

                @if($role === 'student')
                    <a href="{{ route('learning.index') }}" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('learning.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Akademi Belajar
                    </a>

                    <div class="relative" @click.away="careerOpen = false">
                        <button type="button" @click="careerOpen = !careerOpen" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all flex items-center gap-1 cursor-pointer {{ request()->routeIs('interview.*','portfolio.*','resume.*','jobs.*','tracer.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                            Fitur Karir
                            <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': careerOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="careerOpen" x-cloak style="display: none;" class="absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-slate-200 shadow-xl py-2 z-30">
                            <a href="{{ route('interview.index') }}" class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Simulasi Interview</a>
                            <a href="{{ route('portfolio.index') }}" class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Portofolio Kerja</a>
                            <a href="{{ route('resume.index') }}" class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">CV ATS Generator</a>
                            <div class="h-px bg-slate-100 my-1"></div>
                            <a href="{{ route('jobs.index') }}" class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Bursa Kerja Link-Match</a>
                            <a href="{{ route('tracer.index') }}" class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Tracer Study Alumni</a>
                        </div>
                    </div>
                @elseif($role === 'company')
                    <a href="{{ route('company.jobs.index') }}" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('company.jobs.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Kelola Lowongan
                    </a>
                @elseif($role === 'school')
                    <a href="{{ route('school.tracer.index') }}" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('school.tracer.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Tracer Study
                    </a>
                @elseif($role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Kelola Pengguna
                    </a>
                @endif

                <div class="h-6 w-px bg-slate-200 mx-1"></div>

                <div class="hidden xl:flex flex-col text-right">
                    <span class="text-xs font-bold text-slate-900 max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                    <span class="text-[10px] text-slate-500 font-bold uppercase">{{ $role === 'student' ? 'Siswa' : $role }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2.5 rounded-2xl hover:bg-rose-50 hover:text-rose-600 text-slate-500 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-2xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-all shadow-sm">
                    Daftar
                </a>
            @endauth
        </nav>

        {{-- Mobile Hamburger --}}
        <button type="button" @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 cursor-pointer">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen" x-cloak style="display: none;" class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
        <form action="{{ route('search') }}" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari lowongan, modul, portofolio..." class="w-full px-4 py-2 text-xs bg-slate-100 rounded-xl outline-none">
        </form>
        @auth
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Dashboard</a>
            @if(auth()->user()->role === 'student')
                <a href="{{ route('learning.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Akademi Belajar</a>
                <a href="{{ route('interview.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Simulasi Interview</a>
                <a href="{{ route('portfolio.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Portofolio Kerja</a>
                <a href="{{ route('resume.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">CV ATS Generator</a>
                <a href="{{ route('jobs.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Bursa Kerja</a>
                <a href="{{ route('tracer.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">Tracer Study</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-slate-100">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50">Keluar</button>
            </form>
        @else
            <div class="flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-700">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white">Daftar</a>
            </div>
        @endauth
    </div>
</header>
