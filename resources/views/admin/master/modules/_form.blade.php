<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold">Judul Modul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $module->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label fw-semibold">Slug (otomatis jika dikosongkan)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $module->slug ?? '') }}"
               class="form-control @error('slug') is-invalid @enderror" placeholder="contoh: rpl-rest-api-dasar">
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="major" class="form-label fw-semibold">Jurusan</label>
        <select id="major" name="major" class="form-select @error('major') is-invalid @enderror" required>
            <option value="RPL" @selected(old('major', $module->major ?? 'RPL') === 'RPL')>RPL</option>
            <option value="TKJ" @selected(old('major', $module->major ?? 'RPL') === 'TKJ')>TKJ</option>
        </select>
        @error('major')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="skill" class="form-label fw-semibold">Skill / Kompetensi</label>
        <input type="text" id="skill" name="skill" value="{{ old('skill', $module->skill ?? '') }}"
               class="form-control @error('skill') is-invalid @enderror" required>
        @error('skill')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="points_xp_total" class="form-label fw-semibold">Total XP</label>
        <input type="number" id="points_xp_total" name="points_xp_total" min="0"
               value="{{ old('points_xp_total', $module->points_xp_total ?? 300) }}"
               class="form-control @error('points_xp_total') is-invalid @enderror" required>
        @error('points_xp_total')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="order_index" class="form-label fw-semibold">Urutan</label>
        <input type="number" id="order_index" name="order_index" min="1"
               value="{{ old('order_index', $module->order_index ?? 1) }}"
               class="form-control @error('order_index') is-invalid @enderror" required>
        @error('order_index')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $module->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
