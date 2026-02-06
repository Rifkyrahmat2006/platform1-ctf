@extends('template.admin.master')

@section('sidebar')
@include('template.sidebar.admin.rbac')
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="{{ $module->icon ?: 'fas fa-cube' }} mr-2"></i>{{ $module->name }}
        </h1>
        <div>
            <a href="{{ route('rbac.modules.edit', $module) }}" class="btn btn-warning btn-sm shadow-sm">
                <i class="fas fa-edit fa-sm mr-1"></i> Edit
            </a>
            <a href="{{ route('rbac.modules.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Detail Modul</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="{{ $module->icon ?: 'fas fa-cube' }} fa-2x"></i>
                        </div>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Nama</td>
                            <td><strong>{{ $module->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Slug</td>
                            <td><code>{{ $module->slug }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>
                                @if($module->is_active)
                                <span class="badge badge-success">Aktif</span>
                                @else
                                <span class="badge badge-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Urutan</td>
                            <td>{{ $module->order }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Permissions</td>
                            <td><span class="badge badge-info">{{ $module->permissions->count() }}</span></td>
                        </tr>
                    </table>

                    @if($module->description)
                    <hr>
                    <p class="small text-muted mb-0">{{ $module->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">Permissions dalam Modul ini</h6>
                    <a href="{{ route('rbac.permissions.create') }}?module_id={{ $module->id }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus mr-1"></i>Tambah Permission
                    </a>
                </div>
                <div class="card-body">
                    @if($module->permissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Permission</th>
                                    <th>Deskripsi</th>
                                    <th>Guard</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($module->permissions as $index => $permission)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <code class="text-success">{{ $permission->name }}</code>
                                    </td>
                                    <td class="small text-muted">{{ $permission->description ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-secondary">{{ $permission->guard_name }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('rbac.permissions.edit', $permission->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada permission dalam modul ini</p>
                        <a href="{{ route('rbac.permissions.create') }}?module_id={{ $module->id }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus mr-1"></i>Tambah Permission Pertama
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
