<header x-data="{ mobileOpen: false }" class="navbar navbar-expand-lg bg-white border-bottom sticky-top d-print-none">
    <div class="container py-2">
        <a class="navbar-brand fw-bold text-dark" href="{{ auth()->check() ? route('dashboard') : route('landing') }}">SkillBridge</a>
        <button class="navbar-toggler" type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" :class="{ 'show': mobileOpen }">
            <form action="{{ route('search') }}" method="GET" class="d-flex my-3 my-lg-0 mx-lg-auto" role="search">
                <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari lowongan, modul, portofolio..." aria-label="Cari">
            </form>
            <ul class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-2">
                @auth
                    @php($role = auth()->user()->role)
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if($role === 'student')
                        <li class="nav-item"><a class="nav-link" href="{{ route('learning.index') }}">Akademi Belajar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('jobs.index') }}">Lowongan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('portfolio.index') }}">Portofolio</a></li>
                    @elseif($role === 'company')
                        <li class="nav-item"><a class="nav-link" href="{{ route('company.jobs.index') }}">Kelola Lowongan</a></li>
                    @elseif($role === 'school')
                        <li class="nav-item"><a class="nav-link" href="{{ route('school.tracer.index') }}">Tracer Study</a></li>
                    @elseif($role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Kelola Pengguna</a></li>
                    @endif
                    <li class="nav-item ms-lg-2"><a class="nav-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-dark btn-sm" type="submit">Keluar</button></form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-dark btn-sm px-3" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</header>
