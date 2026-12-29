<footer class="bg-white border-top py-4 d-print-none">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 small text-secondary">
        <span>&copy; {{ date('Y') }} SkillBridge SMK. Ekosistem Persiapan Karir Siswa SMK Indonesia.</span>
        <div class="d-flex gap-3 fw-semibold">
            <a class="link-secondary link-underline-opacity-0" href="{{ route('landing') }}#fitur">Fitur Utama</a>
            <a class="link-secondary link-underline-opacity-0" href="{{ route('landing') }}#alur">Alur Kerja</a>
            @if (auth()->check() && auth()->user()->isStudent())
                <a class="link-secondary link-underline-opacity-0" href="{{ route('search') }}">Pencarian Global</a>
            @endif
        </div>
    </div>
</footer>
