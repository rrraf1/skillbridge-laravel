<footer class="py-8 bg-white border-t border-slate-200/80 text-xs text-slate-500 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="font-medium">&copy; {{ date('Y') }} SkillBridge SMK. Ekosistem Persiapan Karir Siswa SMK Indonesia.</p>
        <div class="flex items-center gap-6 font-bold">
            <a href="{{ route('landing') }}#fitur" class="hover:text-blue-600 transition-colors">Fitur Utama</a>
            <a href="{{ route('landing') }}#alur" class="hover:text-blue-600 transition-colors">Alur Kerja</a>
            <a href="{{ route('search') }}" class="hover:text-blue-600 transition-colors">Pencarian Global</a>
        </div>
    </div>
</footer>
