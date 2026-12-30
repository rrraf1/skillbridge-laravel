<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name', $managedUser->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="username" class="form-label fw-semibold">Username (Unik)</label>
        <input type="text" id="username" name="username" value="{{ old('username', $managedUser->username ?? '') }}"
               class="form-control @error('username') is-invalid @enderror" placeholder="contoh: budi_rpl" required>
        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email (Unik)</label>
        <input type="email" id="email" name="email" value="{{ old('email', $managedUser->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="role" class="form-label fw-semibold">Peran</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $managedUser->role ?? 'student') === $value)>
                    {{ $label }} ({{ $value }})
                </option>
            @endforeach
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if (isset($managedUser) && auth()->id() === $managedUser->id)
            <div class="form-text text-warning-emphasis">Anda tidak dapat mencabut peran admin dari akun sendiri.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label fw-semibold">
            Kata Sandi
            @isset($managedUser)
                <span class="fw-normal text-secondary small">(kosongkan jika tidak diubah)</span>
            @endisset
        </label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror" {{ isset($managedUser) ? '' : 'required' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               class="form-control" {{ isset($managedUser) ? '' : 'required' }}>
    </div>
</div>
