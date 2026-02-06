@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cubes mr-2"></i>Manajemen Modul
        </h1>
        <a href="{{ route('rbac.modules.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Modul
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('rbac.modules.index') }}" class="row">
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <input type="text" name="search" class="form-control form-control-sm" 
                               placeholder="Cari modul..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <select name="status" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success btn-sm btn-block">
                        <i class="fas fa-search mr-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modules Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Daftar Modul</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Icon</th>
                            <th>Nama Modul</th>
                            <th>Slug</th>
                            <th width="12%">Permissions</th>
                            <th width="8%">Urutan</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($modules as $index => $module)
                        <tr>
                            <td>{{ $modules->firstItem() + $index }}</td>
                            <td class="text-center">
                                @if($module->icon)
                                <i class="{{ $module->icon }} fa-lg text-success"></i>
                                @else
                                <i class="fas fa-cube fa-lg text-muted"></i>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $module->name }}</strong>
                                @if($module->description)
                                <br><small class="text-muted">{{ Str::limit($module->description, 50) }}</small>
                                @endif
                            </td>
                            <td><code>{{ $module->slug }}</code></td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $module->permissions_count }} permissions</span>
                            </td>
                            <td class="text-center">{{ $module->order }}</td>
                            <td class="text-center">
                                @if($module->is_active)
                                <span class="badge badge-success">Aktif</span>
                                @else
                                <span class="badge badge-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('rbac.modules.show', $module) }}" class="btn btn-info btn-sm" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('rbac.modules.edit', $module) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('rbac.modules.toggle-status', $module) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-{{ $module->is_active ? 'secondary' : 'success' }} btn-sm" 
                                                title="{{ $module->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fas fa-{{ $module->is_active ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                    @if($module->permissions_count == 0)
                                    <form action="{{ route('rbac.modules.destroy', $module) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus modul ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada modul</p>
                                <a href="{{ route('rbac.modules.create') }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus mr-1"></i>Tambah Modul Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $modules->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
