<nav class="mb-4 border-bottom d-print-none" aria-label="Sub-menu Admin">
    <ul class="nav nav-underline flex-wrap gap-3">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : 'text-secondary' }}"
               href="{{ route('admin.dashboard') }}">
                Ringkasan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold' : 'text-secondary' }}"
               href="{{ route('admin.users.index') }}">
                Pengguna
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active fw-semibold' : 'text-secondary' }}"
               href="{{ route('admin.roles.index') }}">
                Role &amp; Permission
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.master.*') ? 'active fw-semibold' : 'text-secondary' }}"
               href="{{ route('admin.master.index') }}">
                Data Master
            </a>
        </li>
    </ul>
</nav>
