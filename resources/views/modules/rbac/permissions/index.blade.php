@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-key mr-2"></i>Manajemen Permission
        </h1>
        <a href="{{ route('rbac.permissions.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Permission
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
            <form method="GET" action="{{ route('rbac.permissions.index') }}" class="row">
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <input type="text" name="search" class="form-control form-control-sm" 
                               placeholder="Cari permission..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <select name="module_id" class="form-control form-control-sm">
                            <option value="">Semua Modul</option>
                            @foreach($modules as $module)
                            <option value="{{ $module->id }}" {{ request('module_id') == $module->id ? 'selected' : '' }}>
                                {{ $module->name }}
                            </option>
                            @endforeach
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

    <!-- Permissions Grouped by Module -->
    @foreach($modules as $module)
    @php
        $modulePermissions = $permissions->where('module_id', $module->id);
    @endphp
    @if($modulePermissions->count() > 0 || !request('module_id'))
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="{{ $module->icon ?: 'fas fa-cube' }} mr-2"></i>{{ $module->name }}
                <span class="badge badge-light ml-2">{{ $modulePermissions->count() }} permissions</span>
            </h6>
        </div>
        <div class="card-body">
            @if($modulePermissions->count() > 0)
            @php
                // Group permissions by subgroup (e.g., admin.rbac.modules -> rbac.modules)
                $groupedPermissions = $modulePermissions->groupBy(function($perm) {
                    $parts = explode('.', $perm->name);
                    array_pop($parts); // Remove action (view, create, etc.)
                    return implode('.', $parts);
                });
            @endphp
            
            @foreach($groupedPermissions as $groupName => $perms)
            <div class="mb-4">
                <h6 class="font-weight-bold text-success mb-3">
                    <i class="fas fa-folder-open mr-1"></i> {{ $groupName }}
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="35%">Permission</th>
                                <th>Deskripsi</th>
                                <th width="8%">Guard</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($perms as $permission)
                            <tr>
                                <td><code class="text-success">{{ $permission->name }}</code></td>
                                <td class="small text-muted">{{ $permission->description ?? '-' }}</td>
                                <td><span class="badge badge-secondary">{{ $permission->guard_name }}</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('rbac.permissions.edit', $permission->id) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('rbac.permissions.destroy', $permission->id) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Yakin ingin menghapus permission ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
            @else
            <p class="text-muted text-center py-3 mb-0">
                <i class="fas fa-inbox mr-1"></i> Belum ada permission untuk modul ini
            </p>
            @endif
        </div>
    </div>
    @endif
    @endforeach

    <!-- Permissions without module -->
    @php
        $orphanPermissions = $permissions->whereNull('module_id');
    @endphp
    @if($orphanPermissions->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-secondary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-question-circle mr-2"></i>Tanpa Modul
                <span class="badge badge-light ml-2">{{ $orphanPermissions->count() }} permissions</span>
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="35%">Permission</th>
                            <th>Deskripsi</th>
                            <th width="8%">Guard</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orphanPermissions as $permission)
                        <tr>
                            <td><code class="text-success">{{ $permission->name }}</code></td>
                            <td class="small text-muted">{{ $permission->description ?? '-' }}</td>
                            <td><span class="badge badge-secondary">{{ $permission->guard_name }}</span></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('rbac.permissions.edit', $permission->id) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('rbac.permissions.destroy', $permission->id) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus permission ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
