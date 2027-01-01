@extends('layouts.app')

@section('title', 'Data Master — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h1 class="h4 fw-bold mb-1">Data Master Platform</h1>
                    <p class="small text-secondary mb-0">Kelola katalog modul belajar dan badge pencapaian siswa.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if ($tab === 'badges')
                        <a href="{{ route('admin.master.badges.create') }}" class="btn btn-primary">Tambah Badge</a>
                    @else
                        <a href="{{ route('admin.master.modules.create') }}" class="btn btn-primary">Tambah Modul</a>
                    @endif
                </div>
            </div>

            <ul class="nav nav-tabs mb-4">
                <li class="nav-item">
                    <a class="nav-link {{ $tab === 'modules' ? 'active fw-semibold' : '' }}"
                       href="{{ route('admin.master.index', ['tab' => 'modules']) }}">
                        Modul Belajar ({{ $modules->total() }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $tab === 'badges' ? 'active fw-semibold' : '' }}"
                       href="{{ route('admin.master.index', ['tab' => 'badges']) }}">
                        Badge ({{ $badges->total() }})
                    </a>
                </li>
            </ul>

            <form method="GET" action="{{ route('admin.master.index') }}" class="row g-2 align-items-end mb-4">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="{{ $tab === 'modules' ? 'col-md-6' : 'col-md-9' }}">
                    <label for="q" class="form-label small fw-semibold mb-1">Cari Data</label>
                    <input type="search" id="q" name="q" value="{{ $search }}" class="form-control"
                           placeholder="{{ $tab === 'modules' ? 'Judul, slug, atau skill...' : 'Nama, slug, atau tipe syarat...' }}">
                </div>
                @if ($tab === 'modules')
                    <div class="col-md-3">
                        <label for="major" class="form-label small fw-semibold mb-1">Jurusan</label>
                        <select id="major" name="major" class="form-select">
                            <option value="">Semua Jurusan</option>
                            <option value="RPL" @selected($selectedMajor === 'RPL')>RPL</option>
                            <option value="TKJ" @selected($selectedMajor === 'TKJ')>TKJ</option>
                        </select>
                    </div>
                @endif
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">Terapkan</button>
                    @if ($search !== '' || $selectedMajor !== '')
                        <a href="{{ route('admin.master.index', ['tab' => $tab]) }}" class="btn btn-light">Reset</a>
                    @endif
                </div>
            </form>

            @if ($tab === 'modules')
                @if ($modules->isEmpty())
                    <p class="text-secondary text-center py-4 mb-0">Belum ada modul belajar yang cocok.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Urutan</th>
                                    <th scope="col">Modul</th>
                                    <th scope="col">Jurusan</th>
                                    <th scope="col">Skill</th>
                                    <th scope="col">XP</th>
                                    <th scope="col">Misi</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modules as $module)
                                    <tr>
                                        <td>{{ $module->order_index }}</td>
                                        <td>
                                            <span class="fw-semibold">{{ $module->title }}</span>
                                            <br><span class="small text-secondary">{{ $module->slug }}</span>
                                        </td>
                                        <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $module->major }}</span></td>
                                        <td>{{ $module->skill }}</td>
                                        <td>{{ $module->points_xp_total }}</td>
                                        <td>{{ $module->missions_count }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('admin.master.modules.edit', $module) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                            <form id="delete-module-{{ $module->id }}" action="{{ route('admin.master.modules.destroy', $module) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                        data-confirm-title="Hapus Modul Belajar?"
                                                        data-confirm-message="Modul {{ $module->title }} beserta misi terkait akan dihapus permanen."
                                                        data-confirm-form="delete-module-{{ $module->id }}">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($modules->hasPages())
                        <div class="mt-4">{{ $modules->links() }}</div>
                    @endif
                @endif
            @else
                @if ($badges->isEmpty())
                    <p class="text-secondary text-center py-4 mb-0">Belum ada badge yang cocok.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Badge</th>
                                    <th scope="col">Ikon</th>
                                    <th scope="col">Syarat</th>
                                    <th scope="col">Penerima</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($badges as $badge)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $badge->name }}</span>
                                            <br><span class="small text-secondary">{{ $badge->slug }}</span>
                                        </td>
                                        <td><code>{{ $badge->icon_name }}</code></td>
                                        <td>{{ $badge->requirement_type }} ({{ $badge->requirement_count }})</td>
                                        <td>{{ $badge->user_badges_count }} siswa</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('admin.master.badges.edit', $badge) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                            <form id="delete-badge-{{ $badge->id }}" action="{{ route('admin.master.badges.destroy', $badge) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                        data-confirm-title="Hapus Badge?"
                                                        data-confirm-message="Badge {{ $badge->name }} akan dihapus permanen."
                                                        data-confirm-form="delete-badge-{{ $badge->id }}">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($badges->hasPages())
                        <div class="mt-4">{{ $badges->links() }}</div>
                    @endif
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
