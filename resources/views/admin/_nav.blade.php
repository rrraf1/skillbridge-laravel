<ul class="nav nav-pills flex-wrap gap-2 mb-4 d-print-none" role="tablist" aria-label="Navigasi Admin">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'bg-white border text-body' }}"
           href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : 'bg-white border text-body' }}"
           href="{{ route('admin.users.index') }}">
            Kelola Pengguna
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : 'bg-white border text-body' }}"
           href="{{ route('admin.roles.index') }}">
            Role &amp; Permission
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.master.*') ? 'active' : 'bg-white border text-body' }}"
           href="{{ route('admin.master.index') }}">
            Data Master
        </a>
    </li>
</ul>
