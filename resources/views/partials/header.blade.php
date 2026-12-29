@php($role = auth()->check() ? auth()->user()->role : null)

<nav class="navbar navbar-expand-lg bg-white border-bottom d-print-none">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ auth()->check() ? route('dashboard') : route('landing') }}">
            SkillBridge
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle align-middle">SMK</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @if ($role === 'student')
                <form class="d-flex flex-grow-1 my-3 my-lg-0 mx-lg-3" role="search" action="{{ route('search') }}" method="GET">
                    <input class="form-control" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari lowongan, modul, portofolio..." aria-label="Pencarian global">
                </form>
            @endif

            <ul class="navbar-nav align-items-lg-center gap-lg-1">
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    @if ($role === 'student')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('assessment.*') ? 'active fw-semibold' : '' }}" href="{{ route('assessment.index') }}">Asesmen</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('learning.*') ? 'active fw-semibold' : '' }}" href="{{ route('learning.index') }}">Akademi Belajar</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('interview.*', 'portfolio.*', 'resume.*', 'jobs.*', 'tracer.*') ? 'active fw-semibold' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Fitur Karir</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('interview.index') }}">Simulasi Interview</a></li>
                                <li><a class="dropdown-item" href="{{ route('portfolio.index') }}">Portofolio Kerja</a></li>
                                <li><a class="dropdown-item" href="{{ route('resume.index') }}">CV ATS Generator</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('jobs.index') }}">Bursa Kerja Link-Match</a></li>
                                <li><a class="dropdown-item" href="{{ route('tracer.index') }}">Tracer Study Alumni</a></li>
                            </ul>
                        </li>
                    @elseif ($role === 'company')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('company.jobs.*') ? 'active fw-semibold' : '' }}" href="{{ route('company.jobs.index') }}">Kelola Lowongan</a>
                        </li>
                    @elseif ($role === 'school')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('school.tracer.*') ? 'active fw-semibold' : '' }}" href="{{ route('school.tracer.index') }}">Tracer Study</a>
                        </li>
                    @elseif ($role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.users.index') }}">Kelola Pengguna</a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name }}
                            <span class="badge text-bg-secondary text-uppercase">{{ $role === 'student' ? 'Siswa' : $role }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-dark btn-sm" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
