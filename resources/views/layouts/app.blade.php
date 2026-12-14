<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SkillBridge SMK — Ekosistem Persiapan Karir Siswa SMK')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased selection:bg-blue-600 selection:text-white">

    @include('partials.header')

    <main class="flex-1">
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
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 print:hidden"
        style="display: none;"
    >
        <div @click.away="open = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <h3 class="text-lg font-extrabold text-slate-900" x-text="title">Konfirmasi</h3>
            <p class="text-sm text-slate-600" x-text="message"></p>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                    Batal
                </button>
                <button type="button" @click="if(formId) document.getElementById(formId).submit(); open = false;" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 text-white hover:bg-rose-700 cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
