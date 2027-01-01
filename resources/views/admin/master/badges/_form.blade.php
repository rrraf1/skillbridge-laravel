<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nama Badge</label>
        <input type="text" id="name" name="name" value="{{ old('name', $badge->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label fw-semibold">Slug (otomatis jika dikosongkan)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $badge->slug ?? '') }}"
               class="form-control @error('slug') is-invalid @enderror" placeholder="contoh: mission-master">
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="icon_name" class="form-label fw-semibold">Nama Ikon</label>
        <input type="text" id="icon_name" name="icon_name" value="{{ old('icon_name', $badge->icon_name ?? 'award') }}"
               class="form-control @error('icon_name') is-invalid @enderror" required>
        @error('icon_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label for="requirement_type" class="form-label fw-semibold">Tipe Syarat</label>
        <input type="text" id="requirement_type" name="requirement_type" value="{{ old('requirement_type', $badge->requirement_type ?? '') }}"
               class="form-control @error('requirement_type') is-invalid @enderror" placeholder="contoh: missions_completed" required>
        @error('requirement_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="requirement_count" class="form-label fw-semibold">Jumlah Syarat</label>
        <input type="number" id="requirement_count" name="requirement_count" min="1"
               value="{{ old('requirement_count', $badge->requirement_count ?? 1) }}"
               class="form-control @error('requirement_count') is-invalid @enderror" required>
        @error('requirement_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $badge->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
