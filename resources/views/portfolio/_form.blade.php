<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Judul Proyek</label>
    <input type="text" id="title" name="title"
           value="{{ old('title', $portfolio?->title) }}"
           class="form-control @error('title') is-invalid @enderror"
           placeholder="Contoh: Aplikasi Kasir UMKM Laravel" required maxlength="255">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">Deskripsi Proyek</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Jelaskan masalah yang diselesaikan, fitur utama, dan peran Anda..." required maxlength="3000">{{ old('description', $portfolio?->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tech_stack_text" class="form-label fw-semibold">Tech Stack (pisahkan dengan koma)</label>
    <input type="text" id="tech_stack_text" name="tech_stack_text"
           value="{{ old('tech_stack_text', implode(', ', $portfolio?->tech_stack ?? [])) }}"
           class="form-control @error('tech_stack') is-invalid @enderror @error('tech_stack.*') is-invalid @enderror"
           placeholder="PHP, Laravel, MySQL, Bootstrap">
    <div class="form-text">Maksimal 15 teknologi. Contoh: Laravel, MySQL, Bootstrap.</div>
    @error('tech_stack')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @error('tech_stack.*')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="project_url" class="form-label fw-semibold">Tautan Demo (opsional)</label>
        <input type="url" id="project_url" name="project_url"
               value="{{ old('project_url', $portfolio?->project_url) }}"
               class="form-control @error('project_url') is-invalid @enderror"
               placeholder="https://contoh-demo.com">
        @error('project_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="repo_url" class="form-label fw-semibold">Tautan Repositori (opsional)</label>
        <input type="url" id="repo_url" name="repo_url"
               value="{{ old('repo_url', $portfolio?->repo_url) }}"
               class="form-control @error('repo_url') is-invalid @enderror"
               placeholder="https://github.com/username/repo">
        @error('repo_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label for="image" class="form-label fw-semibold">
        {{ $portfolio?->image_path ? 'Ganti Gambar Proyek (opsional)' : 'Gambar Proyek (opsional)' }}
    </label>
    <input type="file" id="image" name="image"
           accept="image/jpeg,image/png,image/webp"
           class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>