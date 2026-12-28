<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SkillBridge SMK — Ekosistem Persiapan Karir Siswa SMK')</title>
    @vite(['resources/js/app.js'])
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    @include('partials.header')

    <main class="flex-grow-1">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Modal konfirmasi yang dapat dipakai ulang (lihat resources/js/app.js) --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalTitle" data-confirm-title>Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" data-confirm-message>Apakah Anda yakin?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" data-confirm-yes data-bs-dismiss="modal">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
