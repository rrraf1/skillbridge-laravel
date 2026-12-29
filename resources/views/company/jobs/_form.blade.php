<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Posisi Pekerjaan</label>
    <input type="text" id="title" name="title" value="{{ old('title', $vacancy?->title) }}"
           class="form-control @error('title') is-invalid @enderror" required maxlength="255">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">Deskripsi Pekerjaan</label>
    <textarea id="description" name="description" rows="5" maxlength="5000" required
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $vacancy?->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="requirements_text" class="form-label fw-semibold">Kualifikasi</label>
    <textarea id="requirements_text" name="requirements_text" rows="4"
              class="form-control @error('requirements') is-invalid @enderror @error('requirements.*') is-invalid @enderror"
              placeholder="Satu kualifikasi per baris">{{ old('requirements_text', implode("\n", $vacancy?->requirements ?? [])) }}</textarea>
    <div class="form-text">Tulis satu kualifikasi per baris, maksimal 30 baris.</div>
    @error('requirements')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('requirements.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="location" class="form-label fw-semibold">Lokasi</label>
        <input type="text" id="location" name="location" value="{{ old('location', $vacancy?->location) }}"
               class="form-control @error('location') is-invalid @enderror" required maxlength="255">
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="major_required" class="form-label fw-semibold">Jurusan yang Dibutuhkan</label>
        <select id="major_required" name="major_required" class="form-select @error('major_required') is-invalid @enderror" required>
            @foreach (['all' => 'Semua jurusan', 'RPL' => 'RPL', 'TKJ' => 'TKJ'] as $value => $label)
                <option value="{{ $value }}" @selected(old('major_required', $vacancy?->major_required ?? 'all') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('major_required')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="salary_range" class="form-label fw-semibold">Rentang Gaji (opsional)</label>
        <input type="text" id="salary_range" name="salary_range" value="{{ old('salary_range', $vacancy?->salary_range) }}"
               class="form-control @error('salary_range') is-invalid @enderror" maxlength="100"
               placeholder="Contoh: Rp 4.000.000 - Rp 5.000.000">
        @error('salary_range')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="deadline_at" class="form-label fw-semibold">Batas Lamaran (opsional)</label>
        <input type="date" id="deadline_at" name="deadline_at"
               value="{{ old('deadline_at', $vacancy?->deadline_at?->format('Y-m-d')) }}"
               class="form-control @error('deadline_at') is-invalid @enderror">
        @error('deadline_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
