@extends('layouts.app')

@section('title', 'CV ATS Generator — SkillBridge SMK')

@push('styles')
<style>
    .cv-sheet {
        font-family: Arial, Helvetica, sans-serif;
        line-height: 1.45;
    }

    @media print {
        @page {
            size: A4;
            margin: 14mm;
        }
        body {
            background: #ffffff !important;
        }
        .alert, .d-print-none {
            display: none !important;
        }
        .resume-container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .cv-sheet {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $eduRows = array_values(old('education', $draft['education'] ?? []));
    $expRows = array_values(old('experience', $draft['experience'] ?? []));
    $projRows = array_values(old('projects', $draft['projects'] ?? []));
@endphp

<div class="container py-5 resume-container">

    <div class="card shadow-sm mb-4 d-print-none">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">CV ATS Generator</span>
                <h1 class="h3 fw-bold mt-2 mb-1">Susun CV Ramah ATS</h1>
                <p class="small text-secondary mb-0">
                    @if ($hasSavedCv)
                        CV Anda sudah tersimpan dan siap digunakan untuk melamar lowongan kerja.
                    @else
                        Formulir sudah diisi otomatis dari profil dan portofolio Anda. Klik <strong>Simpan CV</strong> untuk menyimpannya.
                    @endif
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak Cepat</button>
                @if ($hasSavedCv)
                    <a href="{{ route('resume.print') }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark">Versi Cetak A4 / PDF</a>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        {{-- Panel kiri: Form Editor --}}
        <div class="col-lg-6 d-print-none">
            <form method="POST" action="{{ route('resume.save') }}" id="cv-form" class="card shadow-sm">
                @csrf
                @method('PUT')

                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Data Pribadi</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label for="cv-full-name" class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" id="cv-full-name" name="full_name"
                                   value="{{ old('full_name', $draft['full_name']) }}"
                                   class="form-control @error('full_name') is-invalid @enderror" required maxlength="255">
                            @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="cv-email" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="cv-email" name="email"
                                   value="{{ old('email', $draft['email']) }}"
                                   class="form-control @error('email') is-invalid @enderror" required maxlength="255">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="cv-phone" class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" id="cv-phone" name="phone"
                                   value="{{ old('phone', $draft['phone']) }}"
                                   class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" maxlength="30">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="cv-major" class="form-label small fw-semibold">Jurusan</label>
                            <select id="cv-major" name="major" class="form-select @error('major') is-invalid @enderror" required>
                                <option value="RPL" @selected(old('major', $draft['major']) === 'RPL')>RPL</option>
                                <option value="TKJ" @selected(old('major', $draft['major']) === 'TKJ')>TKJ</option>
                            </select>
                            @error('major') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label for="cv-address" class="form-label small fw-semibold">Kota / Alamat</label>
                            <input type="text" id="cv-address" name="address"
                                   value="{{ old('address', $draft['address']) }}"
                                   class="form-control @error('address') is-invalid @enderror" placeholder="Kota Bandung, Jawa Barat" maxlength="500">
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="cv-summary" class="form-label small fw-semibold">Ringkasan Profil</label>
                            <textarea id="cv-summary" name="summary" rows="3" maxlength="1500"
                                      class="form-control @error('summary') is-invalid @enderror"
                                      placeholder="Ceritakan singkat keahlian utama dan target karier Anda...">{{ old('summary', $draft['summary']) }}</textarea>
                            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="cv-skills" class="form-label small fw-semibold">Keahlian (pisahkan dengan koma)</label>
                            <input type="text" id="cv-skills" name="skills_text"
                                   value="{{ old('skills_text', implode(', ', $draft['skills'] ?? [])) }}"
                                   class="form-control @error('skills') is-invalid @enderror"
                                   placeholder="PHP, Laravel, MySQL, Git">
                            @error('skills') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr>

                    {{-- Pendidikan --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 fw-bold mb-0">Pendidikan</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="education">+ Tambah</button>
                    </div>
                    <div id="education-list" class="d-flex flex-column gap-2 mb-4" data-next-index="{{ count($eduRows) }}">
                        @foreach ($eduRows as $i => $edu)
                            <div class="border rounded p-3 bg-body-tertiary cv-row" data-row="education">
                                <div class="row g-2">
                                    <div class="col-12">
                                        <input type="text" name="education[{{ $i }}][school]" value="{{ $edu['school'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Nama Sekolah / Institusi" maxlength="150">
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" name="education[{{ $i }}][major]" value="{{ $edu['major'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Jurusan" maxlength="100">
                                    </div>
                                    <div class="col-md-5 d-flex gap-2">
                                        <input type="text" name="education[{{ $i }}][year]" value="{{ $edu['year'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="2023 - 2026" maxlength="50">
                                        <button type="button" class="btn btn-sm btn-outline-danger flex-shrink-0" data-remove-row>&times;</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    {{-- Pengalaman --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 fw-bold mb-0">Pengalaman &amp; PKL</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="experience">+ Tambah</button>
                    </div>
                    <div id="experience-list" class="d-flex flex-column gap-2 mb-4" data-next-index="{{ count($expRows) }}">
                        @foreach ($expRows as $i => $exp)
                            <div class="border rounded p-3 bg-body-tertiary cv-row" data-row="experience">
                                <div class="row g-2">
                                    <div class="col-12 d-flex gap-2">
                                        <input type="text" name="experience[{{ $i }}][role]" value="{{ $exp['role'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Posisi / Peran (mis. PKL Web Developer)" maxlength="150">
                                        <button type="button" class="btn btn-sm btn-outline-danger flex-shrink-0" data-remove-row>&times;</button>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" name="experience[{{ $i }}][company]" value="{{ $exp['company'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Perusahaan / Instansi" maxlength="150">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="experience[{{ $i }}][period]" value="{{ $exp['period'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Jan - Apr 2026" maxlength="80">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="experience[{{ $i }}][description]" rows="2" class="form-control form-control-sm"
                                                  placeholder="Ringkas tugas atau pencapaian utama..." maxlength="1000">{{ $exp['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    {{-- Proyek --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h5 fw-bold mb-0">Proyek &amp; Portofolio</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="projects">+ Tambah</button>
                    </div>
                    <div id="projects-list" class="d-flex flex-column gap-2 mb-4" data-next-index="{{ count($projRows) }}">
                        @foreach ($projRows as $i => $proj)
                            <div class="border rounded p-3 bg-body-tertiary cv-row" data-row="projects">
                                <div class="row g-2">
                                    <div class="col-12 d-flex gap-2">
                                        <input type="text" name="projects[{{ $i }}][name]" value="{{ $proj['name'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Nama Proyek" maxlength="150">
                                        <button type="button" class="btn btn-sm btn-outline-danger flex-shrink-0" data-remove-row>&times;</button>
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="projects[{{ $i }}][tech]" value="{{ $proj['tech'] ?? '' }}"
                                               class="form-control form-control-sm" placeholder="Teknologi (mis. Laravel, MySQL)" maxlength="200">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="projects[{{ $i }}][description]" rows="2" class="form-control form-control-sm"
                                                  placeholder="Deskripsi singkat proyek..." maxlength="1000">{{ $proj['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan CV</button>
                </div>
            </form>
        </div>

        {{-- Panel kanan: Live Preview ATS --}}
        <div class="col-lg-6">
            <div class="sticky-lg-top" style="top: 1.25rem;">
                <p class="small text-secondary fw-semibold text-uppercase mb-2 d-print-none">Pratinjau Langsung (Format ATS)</p>
                @include('resume._preview', ['draft' => $draft])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('cv-form');
    if (!form) return;

    const val = (id) => document.getElementById(id)?.value.trim() ?? '';

    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };

    const toggleSection = (id, show) => {
        document.getElementById(id)?.classList.toggle('d-none', !show);
    };

    const readRows = (type, keys) => {
        const rows = [];
        document.querySelectorAll(`#${type}-list [data-row="${type}"]`).forEach((card) => {
            const item = {};
            let hasContent = false;
            keys.forEach((k) => {
                const input = card.querySelector(`[name$="[${k}]"]`);
                const v = input ? input.value.trim() : '';
                item[k] = v;
                if (v) hasContent = true;
            });
            if (hasContent) rows.push(item);
        });
        return rows;
    };

    const renderPreview = () => {
        document.getElementById('pv-name').textContent = val('cv-full-name') || 'Nama Lengkap';
        document.getElementById('pv-major').textContent = `Jurusan ${val('cv-major') || 'RPL'}`;
        document.getElementById('pv-contact').textContent = [
            val('cv-email'),
            val('cv-phone'),
            val('cv-address'),
        ].filter(Boolean).join(' | ');

        const summary = val('cv-summary');
        document.getElementById('pv-summary').textContent = summary;
        toggleSection('pv-section-summary', summary.length > 0);

        const skills = val('cv-skills')
            .split(',')
            .map((s) => s.trim())
            .filter(Boolean);
        const uniqueSkills = [...new Set(skills)];
        document.getElementById('pv-skills').textContent = uniqueSkills.join(' · ');
        toggleSection('pv-section-skills', uniqueSkills.length > 0);

        const eduRows = readRows('education', ['school', 'major', 'year']);
        const pvEdu = document.getElementById('pv-education');
        pvEdu.replaceChildren(...eduRows.map((edu) => {
            const wrap = el('div', 'mb-2');
            const top = el('div', 'd-flex justify-content-between gap-2');
            top.appendChild(el('strong', '', edu.school));
            if (edu.year) top.appendChild(el('span', 'text-secondary text-nowrap', edu.year));
            wrap.appendChild(top);
            if (edu.major) wrap.appendChild(el('div', 'text-secondary', edu.major));
            return wrap;
        }));
        toggleSection('pv-section-education', eduRows.length > 0);

        const expRows = readRows('experience', ['role', 'company', 'period', 'description']);
        const pvExp = document.getElementById('pv-experience');
        pvExp.replaceChildren(...expRows.map((exp) => {
            const wrap = el('div', 'mb-2');
            const top = el('div', 'd-flex justify-content-between gap-2');
            top.appendChild(el('strong', '', exp.role));
            if (exp.period) top.appendChild(el('span', 'text-secondary text-nowrap', exp.period));
            wrap.appendChild(top);
            if (exp.company) wrap.appendChild(el('div', 'text-secondary', exp.company));
            if (exp.description) {
                const desc = el('div', 'mt-1', exp.description);
                desc.style.whiteSpace = 'pre-line';
                wrap.appendChild(desc);
            }
            return wrap;
        }));
        toggleSection('pv-section-experience', expRows.length > 0);

        const projRows = readRows('projects', ['name', 'tech', 'description']);
        const pvProj = document.getElementById('pv-projects');
        pvProj.replaceChildren(...projRows.map((proj) => {
            const wrap = el('div', 'mb-2');
            const title = el('div', 'fw-bold');
            title.appendChild(document.createTextNode(proj.name));
            if (proj.tech) {
                title.appendChild(el('span', 'fw-normal text-secondary', ` — ${proj.tech}`));
            }
            wrap.appendChild(title);
            if (proj.description) {
                const desc = el('div', 'mt-1', proj.description);
                desc.style.whiteSpace = 'pre-line';
                wrap.appendChild(desc);
            }
            return wrap;
        }));
        toggleSection('pv-section-projects', projRows.length > 0);
    };

    const makeInput = (tag, name, placeholder, extraClass = '', maxLength = 150) => {
        const input = document.createElement(tag);
        input.name = name;
        input.placeholder = placeholder;
        input.maxLength = maxLength;
        input.className = `form-control form-control-sm ${extraClass}`.trim();
        if (tag === 'textarea') input.rows = 2;
        return input;
    };

    const makeRemoveBtn = () => {
        const btn = el('button', 'btn btn-sm btn-outline-danger flex-shrink-0', '×');
        btn.type = 'button';
        btn.dataset.removeRow = '';
        return btn;
    };

    const buildRow = (type, index) => {
        const card = el('div', 'border rounded p-3 bg-body-tertiary cv-row');
        card.dataset.row = type;
        const grid = el('div', 'row g-2');

        if (type === 'education') {
            const c1 = el('div', 'col-12');
            c1.appendChild(makeInput('input', `education[${index}][school]`, 'Nama Sekolah / Institusi'));
            const c2 = el('div', 'col-md-7');
            c2.appendChild(makeInput('input', `education[${index}][major]`, 'Jurusan', '', 100));
            const c3 = el('div', 'col-md-5 d-flex gap-2');
            c3.append(makeInput('input', `education[${index}][year]`, '2023 - 2026', '', 50), makeRemoveBtn());
            grid.append(c1, c2, c3);
        } else if (type === 'experience') {
            const c1 = el('div', 'col-12 d-flex gap-2');
            c1.append(makeInput('input', `experience[${index}][role]`, 'Posisi / Peran (mis. PKL Web Developer)'), makeRemoveBtn());
            const c2 = el('div', 'col-md-7');
            c2.appendChild(makeInput('input', `experience[${index}][company]`, 'Perusahaan / Instansi'));
            const c3 = el('div', 'col-md-5');
            c3.appendChild(makeInput('input', `experience[${index}][period]`, 'Jan - Apr 2026', '', 80));
            const c4 = el('div', 'col-12');
            c4.appendChild(makeInput('textarea', `experience[${index}][description]`, 'Ringkas tugas atau pencapaian utama...', '', 1000));
            grid.append(c1, c2, c3, c4);
        } else if (type === 'projects') {
            const c1 = el('div', 'col-12 d-flex gap-2');
            c1.append(makeInput('input', `projects[${index}][name]`, 'Nama Proyek'), makeRemoveBtn());
            const c2 = el('div', 'col-12');
            c2.appendChild(makeInput('input', `projects[${index}][tech]`, 'Teknologi (mis. Laravel, MySQL)', '', 200));
            const c3 = el('div', 'col-12');
            c3.appendChild(makeInput('textarea', `projects[${index}][description]`, 'Deskripsi singkat proyek...', '', 1000));
            grid.append(c1, c2, c3);
        }

        card.appendChild(grid);
        return card;
    };

    document.querySelectorAll('[data-add-row]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.addRow;
            const list = document.getElementById(`${type}-list`);
            const next = Number(list.dataset.nextIndex || 0);
            list.appendChild(buildRow(type, next));
            list.dataset.nextIndex = String(next + 1);
            renderPreview();
        });
    });

    form.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('[data-remove-row]');
        if (removeBtn) {
            removeBtn.closest('.cv-row')?.remove();
            renderPreview();
        }
    });

    form.addEventListener('input', renderPreview);
    form.addEventListener('change', renderPreview);
})();
</script>
@endpush