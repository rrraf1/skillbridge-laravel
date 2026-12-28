<div class="cv-sheet bg-white border rounded p-4 p-md-5 text-dark" id="cv-preview">
    <header class="border-bottom border-2 border-dark pb-3 mb-3">
        <h2 class="h4 fw-bold text-uppercase mb-1" id="pv-name">{{ $draft['full_name'] ?: 'Nama Lengkap' }}</h2>
        <p class="small text-secondary mb-1" id="pv-major">Jurusan {{ $draft['major'] ?? 'RPL' }}</p>
        <p class="small mb-0" id="pv-contact">
            {{ collect([$draft['email'] ?? null, $draft['phone'] ?? null, $draft['address'] ?? null])->filter()->implode(' | ') }}
        </p>
    </header>

    <section class="mb-3 {{ empty($draft['summary']) ? 'd-none' : '' }}" id="pv-section-summary">
        <h3 class="h6 fw-bold text-uppercase border-bottom pb-1 mb-2">Ringkasan Profil</h3>
        <p class="small mb-0" style="white-space: pre-line;" id="pv-summary">{{ $draft['summary'] ?? '' }}</p>
    </section>

    <section class="mb-3 {{ empty($draft['skills']) ? 'd-none' : '' }}" id="pv-section-skills">
        <h3 class="h6 fw-bold text-uppercase border-bottom pb-1 mb-2">Keahlian</h3>
        <p class="small mb-0" id="pv-skills">{{ implode(' · ', $draft['skills'] ?? []) }}</p>
    </section>

    <section class="mb-3 {{ empty($draft['education']) ? 'd-none' : '' }}" id="pv-section-education">
        <h3 class="h6 fw-bold text-uppercase border-bottom pb-1 mb-2">Pendidikan</h3>
        <div id="pv-education" class="small">
            @foreach ($draft['education'] ?? [] as $edu)
                <div class="mb-2">
                    <div class="d-flex justify-content-between gap-2">
                        <strong>{{ $edu['school'] ?? '' }}</strong>
                        @if (! empty($edu['year']))
                            <span class="text-secondary text-nowrap">{{ $edu['year'] }}</span>
                        @endif
                    </div>
                    @if (! empty($edu['major']))
                        <div class="text-secondary">{{ $edu['major'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-3 {{ empty($draft['experience']) ? 'd-none' : '' }}" id="pv-section-experience">
        <h3 class="h6 fw-bold text-uppercase border-bottom pb-1 mb-2">Pengalaman &amp; PKL</h3>
        <div id="pv-experience" class="small">
            @foreach ($draft['experience'] ?? [] as $exp)
                <div class="mb-2">
                    <div class="d-flex justify-content-between gap-2">
                        <strong>{{ $exp['role'] ?? '' }}</strong>
                        @if (! empty($exp['period']))
                            <span class="text-secondary text-nowrap">{{ $exp['period'] }}</span>
                        @endif
                    </div>
                    @if (! empty($exp['company']))
                        <div class="text-secondary">{{ $exp['company'] }}</div>
                    @endif
                    @if (! empty($exp['description']))
                        <div class="mt-1" style="white-space: pre-line;">{{ $exp['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-0 {{ empty($draft['projects']) ? 'd-none' : '' }}" id="pv-section-projects">
        <h3 class="h6 fw-bold text-uppercase border-bottom pb-1 mb-2">Proyek &amp; Portofolio</h3>
        <div id="pv-projects" class="small">
            @foreach ($draft['projects'] ?? [] as $proj)
                <div class="mb-2">
                    <div class="fw-bold">
                        {{ $proj['name'] ?? '' }}
                        @if (! empty($proj['tech']))
                            <span class="fw-normal text-secondary">— {{ $proj['tech'] }}</span>
                        @endif
                    </div>
                    @if (! empty($proj['description']))
                        <div class="mt-1" style="white-space: pre-line;">{{ $proj['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>