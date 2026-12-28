<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SkillBridge SMK - Ekosistem Persiapan Karir Siswa SMK')</title>
    @vite(['resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-white text-dark">

    @include('partials.header')

    <main class="flex-grow-1">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Reusable Confirmation Modal --}}
    <div
        x-data="{ open: false, title: '', message: '', formId: null }"
        x-on:confirm-modal.window="open = true; title = $event.detail.title; message = $event.detail.message; formId = $event.detail.formId"
        x-show="open"
        x-cloak
        class="position-fixed top-0 start-0 z-3 align-items-center justify-content-center w-100 h-100 bg-dark bg-opacity-50 p-3 d-print-none"
        :class="{ 'd-flex': open }"
        style="display: none;"
    >
        <div @click.away="open = false" class="bg-white rounded border p-4 shadow w-100" style="max-width: 28rem">
            <h3 class="h5 fw-bold" x-text="title">Konfirmasi</h3>
            <p class="text-secondary" x-text="message"></p>
            <div class="d-flex justify-content-end gap-2">
                <button type="button" @click="open = false" class="btn btn-outline-secondary btn-sm">
                    Batal
                </button>
                <button type="button" @click="if(formId) document.getElementById(formId).submit(); open = false;" class="btn btn-dark btn-sm">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
