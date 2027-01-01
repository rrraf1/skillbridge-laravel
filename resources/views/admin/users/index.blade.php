@extends('layouts.app')

@section('title', 'Kelola Pengguna — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h1 class="h4 fw-bold mb-1">Kelola Pengguna</h1>
                    <p class="small text-secondary mb-0">Tambah, perbarui, tetapkan peran, atau hapus akun pengguna platform.</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-md-6">
                    <label for="q" class="form-label small fw-semibold mb-1">Cari Pengguna</label>
                    <input type="search" id="q" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Nama, username, atau email...">
                </div>
                <div class="col-md-3">
                    <label for="role" class="form-label small fw-semibold mb-1">Filter Peran</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Semua Peran</option>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" @selected($selectedRole === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">Terapkan</button>
                    @if ($search !== '' || $selectedRole !== '')
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Reset</a>
                    @endif
                </div>
            </form>

            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <p class="fw-semibold mb-1">Tidak Ada Pengguna Ditemukan</p>
                    <p class="small text-secondary mb-0">Ubah kata kunci pencarian atau filter peran.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Pengguna</th>
                                <th scope="col">Username</th>
                                <th scope="col">Email</th>
                                <th scope="col">Peran</th>
                                <th scope="col">Terdaftar</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $roleBadgeClasses = [
                                    'admin' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
                                    'school' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
                                    'company' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
                                    'student' => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
                                ];
                            @endphp
                            @foreach ($users as $item)
                                @php($isSelf = auth()->id() === $item->id)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $item->name }}</span>
                                        @if ($isSelf)
                                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1">Anda</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ '@' . $item->username }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        <span class="badge text-uppercase {{ $roleBadgeClasses[$item->role] ?? 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle' }}">
                                            {{ $roles[$item->role] ?? $item->role }}
                                        </span>
                                    </td>
                                    <td class="small text-secondary text-nowrap">{{ $item->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                                        @if (! $isSelf)
                                            <form id="delete-user-{{ $item->id }}" action="{{ route('admin.users.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                        data-confirm-title="Hapus Pengguna?"
                                                        data-confirm-message="Akun {{ $item->name }} ({{ '@' . $item->username }}) akan dihapus permanen beserta data terkait."
                                                        data-confirm-form="delete-user-{{ $item->id }}">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="mt-4">{{ $users->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
