@extends('layouts.app')

@section('title', 'Role & Permission — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h1 class="h4 fw-bold mb-1">Manajemen Role &amp; Permission (Spatie)</h1>
            <p class="small text-secondary mb-0">
                Atur hak akses granular untuk setiap peran. Permission inti peran <strong>admin</strong>
                ({{ implode(', ', $protectedAdminPermissions) }}) dilindungi agar akses administrator tidak terkunci.
            </p>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($roles as $role)
            @php($assigned = $role->permissions->pluck('name')->all())
            <div class="col-lg-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h2 class="h5 fw-bold text-capitalize mb-0">{{ $role->name }}</h2>
                                <span class="small text-secondary">{{ $role->users_count }} pengguna</span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">
                                {{ count($assigned) }} permission
                            </span>
                        </div>

                        <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="d-flex flex-column flex-grow-1">
                            @csrf
                            @method('PUT')

                            <div class="row g-2 mb-4">
                                @foreach ($permissions as $permission)
                                    @php($isProtected = $role->name === 'admin' && in_array($permission->name, $protectedAdminPermissions, true))
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   id="role-{{ $role->id }}-perm-{{ $permission->id }}"
                                                   name="permissions[]"
                                                   value="{{ $permission->name }}"
                                                   @checked(in_array($permission->name, $assigned, true))>
                                            <label class="form-check-label small" for="role-{{ $role->id }}-perm-{{ $permission->id }}">
                                                {{ $permission->name }}
                                                @if ($isProtected)
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1">Inti</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-auto border-top pt-3 text-end">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Permission {{ ucfirst($role->name) }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
